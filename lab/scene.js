const THREE_URL = 'https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js';

const root = document.querySelector('[data-lab]');
if (root) initLab(root);

function initLab(rootEl) {
  const stage = rootEl.querySelector('[data-lab-stage]');
  const canvas = rootEl.querySelector('[data-lab-canvas]');
  const fallback = rootEl.querySelector('[data-lab-fallback]');
  const fallbackCopy = rootEl.querySelector('[data-lab-fallback-copy]');
  const hint = rootEl.querySelector('[data-lab-hint]');
  const hud = {
    webgl: rootEl.querySelector('[data-lab-webgl]'),
    three: rootEl.querySelector('[data-lab-three]'),
    fps: rootEl.querySelector('[data-lab-fps]'),
    motion: rootEl.querySelector('[data-lab-motion]'),
  };

  const forceFallback = new URLSearchParams(location.search).has('fallback');
  const reducedMotion = forceFallback || matchMedia('(prefers-reduced-motion: reduce)').matches;
  const webglOk = canUseWebGL();

  setText(hud.webgl, webglOk ? 'ok' : 'indisponível');
  setText(hud.motion, reducedMotion ? 'reduzido' : 'completo');

  if (!webglOk || reducedMotion) {
    showFallback(
      fallback,
      fallbackCopy,
      hint,
      canvas,
      reducedMotion
        ? 'Movimento reduzido está ativo. A cena 3D ficou desligada de propósito.'
        : 'Este navegador não expõe WebGL. A versão HTML permanece no lugar.'
    );
    setText(hud.three, 'não carregado');
    setText(hud.fps, '—');
    return;
  }

  const io = new IntersectionObserver((entries) => {
    const visible = entries.some((entry) => entry.isIntersecting);
    if (!visible) return;
    io.disconnect();
    mountScene({ stage, canvas, fallback, fallbackCopy, hint, hud }).catch((error) => {
      console.error(error);
      showFallback(
        fallback,
        fallbackCopy,
        hint,
        canvas,
        'A cena 3D não carregou. O conteúdo em HTML continua disponível.'
      );
      setText(hud.three, 'falhou');
    });
  }, { rootMargin: '80px' });

  io.observe(stage);
}

async function mountScene({ stage, canvas, fallback, fallbackCopy, hint, hud }) {
  setText(hud.three, 'carregando…');
  const THREE = await import(THREE_URL);
  setText(hud.three, 'carregado');

  const coarse = matchMedia('(pointer: coarse)').matches;
  const renderer = new THREE.WebGLRenderer({
    canvas,
    antialias: !coarse,
    alpha: true,
    powerPreference: 'high-performance',
  });
  renderer.setClearColor(0x000000, 0);
  renderer.outputColorSpace = THREE.SRGBColorSpace;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 40);
  const station = createMonitor(THREE);
  scene.add(station);
  addLights(THREE, scene);

  const pointer = { targetX: 0, targetY: 0, x: 0, y: 0, dragging: false };
  bindPointer(stage, pointer, coarse);

  let paused = document.hidden;
  let raf = 0;
  let frames = 0;
  let lastFpsAt = performance.now();
  const clock = new THREE.Clock();

  const resize = () => {
    const width = stage.clientWidth || 1;
    const height = stage.clientHeight || 1;
    const dpr = Math.min(window.devicePixelRatio || 1, coarse ? 1.25 : 1.75);
    renderer.setPixelRatio(dpr);
    renderer.setSize(width, height, false);
    camera.aspect = width / height;
    camera.position.set(width < 700 ? 0.55 : 1.05, 0.42, width < 700 ? 4.8 : 3.85);
    camera.lookAt(0, -0.05, 0);
    camera.updateProjectionMatrix();
  };

  const tick = () => {
    raf = requestAnimationFrame(tick);
    if (paused) return;

    const t = clock.getElapsedTime();
    pointer.x += (pointer.targetX - pointer.x) * 0.08;
    pointer.y += (pointer.targetY - pointer.y) * 0.08;
    station.rotation.y = -0.42 + pointer.x * 0.55 + Math.sin(t * 0.35) * 0.06;
    station.rotation.x = 0.08 - pointer.y * 0.28;
    station.position.y = Math.sin(t * 0.9) * 0.05;
    renderer.render(scene, camera);

    frames += 1;
    const now = performance.now();
    if (now - lastFpsAt >= 500) {
      setText(hud.fps, String(Math.round((frames * 1000) / (now - lastFpsAt))));
      frames = 0;
      lastFpsAt = now;
    }
  };

  const setPaused = (next) => {
    paused = next;
    if (!paused) clock.getDelta();
  };

  const visIo = new IntersectionObserver((entries) => {
    setPaused(document.hidden || !entries.some((entry) => entry.isIntersecting));
  }, { threshold: 0.05 });

  const onVisibility = () => setPaused(document.hidden);
  const onResize = () => resize();

  resize();
  renderer.render(scene, camera);
  tick();
  visIo.observe(stage);
  document.addEventListener('visibilitychange', onVisibility);
  window.addEventListener('resize', onResize);
  new ResizeObserver(resize).observe(stage);

  fallback.hidden = true;
  hint.hidden = false;
}

function createMonitor(THREE) {
  const group = new THREE.Group();
  const dark = new THREE.MeshStandardMaterial({
    color: 0x1a1a24,
    metalness: 0.42,
    roughness: 0.38,
  });
  const darker = new THREE.MeshStandardMaterial({
    color: 0x101018,
    metalness: 0.3,
    roughness: 0.5,
  });

  const texture = new THREE.CanvasTexture(drawScreen());
  texture.colorSpace = THREE.SRGBColorSpace;
  const screenMat = new THREE.MeshStandardMaterial({
    map: texture,
    emissive: 0x7c6af7,
    emissiveMap: texture,
    emissiveIntensity: 0.28,
    roughness: 0.22,
    metalness: 0.05,
  });

  const bezel = new THREE.Mesh(new THREE.BoxGeometry(1.78, 1.12, 0.16), dark);
  const screen = new THREE.Mesh(new THREE.PlaneGeometry(1.54, 0.9), screenMat);
  screen.position.z = 0.082;
  const neck = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.36, 0.1), darker);
  neck.position.set(0, -0.72, 0.02);
  const base = new THREE.Mesh(new THREE.BoxGeometry(0.82, 0.06, 0.48), dark);
  base.position.set(0, -0.92, 0.06);

  const glow = new THREE.Mesh(
    new THREE.CircleGeometry(1.55, 48),
    new THREE.MeshBasicMaterial({
      color: 0x7c6af7,
      transparent: true,
      opacity: 0.14,
      depthWrite: false,
    })
  );
  glow.position.set(0, 0.05, -0.42);

  const shadow = new THREE.Mesh(
    new THREE.CircleGeometry(0.95, 32),
    new THREE.MeshBasicMaterial({
      color: 0x000000,
      transparent: true,
      opacity: 0.28,
      depthWrite: false,
    })
  );
  shadow.rotation.x = -Math.PI / 2;
  shadow.position.set(0, -0.98, 0.08);

  group.add(glow, shadow, bezel, screen, neck, base);
  group.position.y = 0.18;
  group.rotation.y = -0.42;
  group.rotation.x = 0.08;
  return group;
}

function drawScreen() {
  const canvas = document.createElement('canvas');
  canvas.width = 1024;
  canvas.height = 640;
  const ctx = canvas.getContext('2d');
  const gradient = ctx.createLinearGradient(0, 0, 1024, 640);
  gradient.addColorStop(0, '#141422');
  gradient.addColorStop(1, '#0b141c');
  ctx.fillStyle = gradient;
  ctx.fillRect(0, 0, 1024, 640);
  ctx.fillStyle = '#7c6af7';
  ctx.fillRect(0, 0, 8, 640);
  ctx.fillStyle = '#5eead4';
  ctx.fillRect(0, 632, 1024, 8);

  ctx.font = '600 40px ui-monospace, monospace';
  ctx.fillStyle = '#5eead4';
  ctx.fillText('~/portfolio', 56, 92);

  ctx.font = '400 30px ui-monospace, monospace';
  ctx.fillStyle = '#888899';
  ctx.fillText('$ scene --proto 1', 56, 168);
  ctx.fillStyle = '#f0f0f5';
  ctx.fillText('camera  ·  light  ·  monitor', 56, 230);
  ctx.fillStyle = '#7c6af7';
  ctx.fillText('>', 56, 330);
  ctx.fillStyle = '#f0f0f5';
  ctx.fillText('validar 3D sem tocar na home', 92, 330);
  ctx.fillStyle = '#888899';
  ctx.fillText('lazy load · pause offscreen · fallback', 56, 400);
  return canvas;
}

function addLights(THREE, scene) {
  scene.add(new THREE.AmbientLight(0x9aa0b8, 0.42));
  const key = new THREE.DirectionalLight(0xffffff, 1.7);
  key.position.set(3.2, 2.8, 2.4);
  scene.add(key);
  const rim = new THREE.PointLight(0x5eead4, 16, 16);
  rim.position.set(-2.8, 1.1, 1.8);
  scene.add(rim);
  const fill = new THREE.PointLight(0x7c6af7, 12, 14);
  fill.position.set(1.8, -0.2, 2.2);
  scene.add(fill);
}

function bindPointer(stage, pointer, coarse) {
  const update = (event) => {
    const rect = stage.getBoundingClientRect();
    pointer.targetX = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
    pointer.targetY = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
  };

  if (coarse) {
    stage.addEventListener('pointerdown', (event) => {
      pointer.dragging = true;
      stage.setPointerCapture(event.pointerId);
      update(event);
    });
    stage.addEventListener('pointermove', (event) => {
      if (pointer.dragging) update(event);
    });
    stage.addEventListener('pointerup', () => {
      pointer.dragging = false;
    });
    stage.addEventListener('pointercancel', () => {
      pointer.dragging = false;
    });
    return;
  }

  stage.addEventListener('pointermove', update);
  stage.addEventListener('pointerleave', () => {
    pointer.targetX = 0;
    pointer.targetY = 0;
  });
}

function canUseWebGL() {
  try {
    const canvas = document.createElement('canvas');
    return Boolean(canvas.getContext('webgl2') || canvas.getContext('webgl'));
  } catch {
    return false;
  }
}

function showFallback(fallback, fallbackCopy, hint, canvas, message) {
  fallback.hidden = false;
  setText(fallbackCopy, message);
  hint.hidden = true;
  canvas.style.display = 'none';
}

function setText(node, value) {
  if (node) node.textContent = value;
}
