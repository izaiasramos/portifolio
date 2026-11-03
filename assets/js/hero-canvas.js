const stage = document.getElementById('heroFxStage');
const canvas = document.getElementById('heroParticleCanvas');
const hero = document.getElementById('hero');

if (stage && canvas && hero && stage.dataset.fxState === 'loading') {
  const ctx = canvas.getContext('2d', { alpha: true });
  if (!ctx) {
    stage.dataset.fxState = 'error';
  } else {
    let width = 1;
    let height = 1;
    let dpr = 1;
    let frameId = 0;
    let running = false;
    let inViewport = false;
    let lastFrame = 0;
    let lastConnectionUpdate = 0;
    let pointerX = 0;
    let pointerY = 0;
    let smoothX = 0;
    let smoothY = 0;
    let pointerActive = false;
    let pointerDirty = false;
    let pointerClientX = 0;
    let pointerClientY = 0;
    let heroRect = null;
    let pointerWasActive = false;

    const count = innerWidth < 1024 ? 140 : innerWidth < 1440 ? 200 : 260;
    const maxNeighbors = innerWidth < 1024 ? 1 : 2;
    const maxSegments = count * maxNeighbors;
    const x = new Float32Array(count);
    const y = new Float32Array(count);
    const baseX = new Float32Array(count);
    const baseY = new Float32Array(count);
    const phase = new Float32Array(count);
    const depth = new Float32Array(count);
    const follower = new Uint8Array(count);
    const shapeX = new Float32Array(count);
    const shapeY = new Float32Array(count);
    const nextShapeX = new Float32Array(count);
    const nextShapeY = new Float32Array(count);
    const shapeSegmentIndex = new Uint8Array(count);
    const nextShapeSegmentIndex = new Uint8Array(count);
    const followerIndices = new Uint16Array(Math.ceil(count / 4));
    const next = new Int32Array(count);
    const cellHead = new Int32Array(count * 10);
    const connectionA = new Uint16Array(maxSegments);
    const connectionB = new Uint16Array(maxSegments);
    let connectionCount = 0;
    let connectionRadius = 110;
    let gridCols = 1;
    let gridRows = 1;
    let followerCount = 0;
    let currentShape = Math.floor(Math.random() * 3);
    let nextShape = currentShape;
    let shapeTransitionStarted = 0;
    let nextShapeChange = 0;
    const shapeHoldSeconds = 4.8;
    const shapeMorphSeconds = 1.25;

    const shapeSegments = [
      [
        [-.92,-.82,-.92,.82], [-1.06,-.82,-.78,-.82], [-1.06,.82,-.78,.82],
        [-.3,-.82,-.3,.82], [-.3,-.82,.22,-.82], [.22,-.82,.48,-.64],
        [.48,-.64,.48,-.23], [.48,-.23,.22,-.04], [.22,-.04,-.3,-.04],
        [-.3,-.04,.27,-.04], [.27,-.04,.56,.18], [.56,.18,.56,.6],
        [.56,.6,.27,.82], [.27,.82,-.3,.82]
      ],
      [
        [-1.02,0,-.5,-.56], [-.5,-.56,-.38,-.42], [-.38,-.42,-.76,0],
        [-.76,0,-.38,.42], [-.38,.42,-.5,.56], [-.5,.56,-1.02,0],
        [-.13,.82,.13,-.82], [.38,-.56,1.02,0], [1.02,0,.38,.56],
        [.38,.56,.27,.41], [.27,.41,.75,0], [.75,0,.27,-.41], [.27,-.41,.38,-.56]
      ],
      [
        [-.22,-.86,.22,-.86], [.22,-.86,.22,-.65], [.22,-.65,.57,-.5],
        [.57,-.5,.72,-.62], [.72,-.62,.94,-.31], [.94,-.31,.77,-.21],
        [.77,-.21,.8,.18], [.8,.18,.98,.27], [.98,.27,.76,.62],
        [.76,.62,.56,.5], [.56,.5,.22,.65], [.22,.65,.22,.86],
        [.22,.86,-.22,.86], [-.22,.86,-.22,.65], [-.22,.65,-.56,.5],
        [-.56,.5,-.76,.62], [-.76,.62,-.98,.27], [-.98,.27,-.8,.18],
        [-.8,.18,-.77,-.21], [-.77,-.21,-.94,-.31], [-.94,-.31,-.72,-.62],
        [-.72,-.62,-.57,-.5], [-.57,-.5,-.22,-.65], [-.22,-.65,-.22,-.86],
        [-.32,0,-.18,-.25], [-.18,-.25,.12,-.31], [.12,-.31,.34,-.1],
        [.34,-.1,.27,.2], [.27,.2,0,.34], [0,.34,-.27,.2],
        [-.27,.2,-.34,-.1], [-.34,-.1,-.18,-.25]
      ]
    ];

    const shapeBreaks = [
      [1, 2, 3, 4, 9],
      [6, 7],
      [24]
    ];

    const isShapeBreak = (shapeId, order) => {
      const breaks = shapeBreaks[shapeId];
      for (let i = 0; i < breaks.length; i += 1) {
        if (breaks[i] === order) return true;
      }
      return false;
    };

    const setPolylinePoint = (shapeId, progress) => {
      const segments = shapeSegments[shapeId];
      let totalLength = 0;
      for (let i = 0; i < segments.length; i += 1) {
        const segment = segments[i];
        totalLength += Math.hypot(segment[2] - segment[0], segment[3] - segment[1]);
      }
      let distance = progress * totalLength;
      for (let i = 0; i < segments.length; i += 1) {
        const segment = segments[i];
        const length = Math.hypot(segment[2] - segment[0], segment[3] - segment[1]);
        if (distance <= length || i === segments.length - 1) {
          const local = length ? Math.min(1, distance / length) : 0;
          return [
            segment[0] + (segment[2] - segment[0]) * local,
            segment[1] + (segment[3] - segment[1]) * local,
            i
          ];
        }
        distance -= length;
      }
      return [0, 0, 0];
    };

    const writeShape = (shapeId, outX, outY) => {
      const total = Math.max(1, followerCount);
      for (let order = 0; order < total; order += 1) {
        const i = followerIndices[order];
        const point = setPolylinePoint(shapeId, order / total);
        outX[i] = point[0];
        outY[i] = point[1];
        const segmentBuffer = outX === shapeX ? shapeSegmentIndex : nextShapeSegmentIndex;
        segmentBuffer[i] = point[2];
      }
    };

    const chooseNextShape = () => {
      let candidate = Math.floor(Math.random() * 3);
      if (candidate === currentShape) candidate = (candidate + 1 + Math.floor(Math.random() * 2)) % 3;
      return candidate;
    };

    const beginShapeTransition = (seconds) => {
      for (let order = 0; order < followerCount; order += 1) {
        const i = followerIndices[order];
        shapeX[i] = nextShapeX[i];
        shapeY[i] = nextShapeY[i];
        shapeSegmentIndex[i] = nextShapeSegmentIndex[i];
      }
      currentShape = nextShape;
      nextShape = chooseNextShape();
      writeShape(nextShape, nextShapeX, nextShapeY);
      shapeTransitionStarted = seconds;
      nextShapeChange = seconds + shapeMorphSeconds + shapeHoldSeconds;
    };

    const distribute = () => {
      followerCount = 0;
      for (let i = 0; i < count; i += 1) {
        baseX[i] = (Math.random() * 1.12 - 0.06) * width;
        baseY[i] = (Math.random() * 1.16 - 0.08) * height;
        x[i] = baseX[i];
        y[i] = baseY[i];
        phase[i] = Math.random() * Math.PI * 2;
        depth[i] = 0.6 + Math.random() * 0.8;
        follower[i] = i % 4 === 0 ? 1 : 0;
        if (follower[i]) {
          followerIndices[followerCount] = i;
          followerCount += 1;
        }
      }
      writeShape(currentShape, shapeX, shapeY);
      nextShape = currentShape;
      writeShape(nextShape, nextShapeX, nextShapeY);
      shapeTransitionStarted = 0;
      nextShapeChange = 0;
    };

    const rebuildConnections = () => {
      const cells = gridCols * gridRows;
      if (cells > cellHead.length) return;
      cellHead.fill(-1, 0, cells);
      for (let i = 0; i < count; i += 1) {
        const gx = Math.max(0, Math.min(gridCols - 1, Math.floor(x[i] / connectionRadius)));
        const gy = Math.max(0, Math.min(gridRows - 1, Math.floor(y[i] / connectionRadius)));
        const cell = gx + gy * gridCols;
        next[i] = cellHead[cell];
        cellHead[cell] = i;
      }

      connectionCount = 0;
      const radiusSq = connectionRadius * connectionRadius;
      for (let i = 0; i < count && connectionCount < maxSegments; i += 1) {
        const gx = Math.max(0, Math.min(gridCols - 1, Math.floor(x[i] / connectionRadius)));
        const gy = Math.max(0, Math.min(gridRows - 1, Math.floor(y[i] / connectionRadius)));
        let neighbors = 0;
        for (let cy = -1; cy <= 1 && neighbors < maxNeighbors; cy += 1) {
          const ny = gy + cy;
          if (ny < 0 || ny >= gridRows) continue;
          for (let cx = -1; cx <= 1 && neighbors < maxNeighbors; cx += 1) {
            const nx = gx + cx;
            if (nx < 0 || nx >= gridCols) continue;
            let other = cellHead[nx + ny * gridCols];
            while (other !== -1 && neighbors < maxNeighbors && connectionCount < maxSegments) {
              if (other > i) {
                const dx = x[other] - x[i];
                const dy = y[other] - y[i];
                if (dx * dx + dy * dy < radiusSq) {
                  connectionA[connectionCount] = i;
                  connectionB[connectionCount] = other;
                  connectionCount += 1;
                  neighbors += 1;
                }
              }
              other = next[other];
            }
          }
        }
      }
    };

    const resize = () => {
      const rect = stage.getBoundingClientRect();
      heroRect = hero.getBoundingClientRect();
      width = Math.max(1, Math.round(rect.width));
      height = Math.max(1, Math.round(rect.height));
      dpr = Math.min(devicePixelRatio || 1, 1.35);
      canvas.width = Math.round(width * dpr);
      canvas.height = Math.round(height * dpr);
      canvas.style.width = `${width}px`;
      canvas.style.height = `${height}px`;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      connectionRadius = Math.max(78, Math.min(124, height * 0.17));
      gridCols = Math.max(1, Math.ceil(width / connectionRadius));
      gridRows = Math.max(1, Math.ceil(height / connectionRadius));
      distribute();
      rebuildConnections();
    };

    const update = (seconds) => {
      smoothX += (pointerX - smoothX) * 0.14;
      smoothY += (pointerY - smoothY) * 0.14;

      if (pointerActive && nextShapeChange === 0) {
        nextShapeChange = seconds + shapeHoldSeconds;
      } else if (pointerActive && seconds >= nextShapeChange) {
        beginShapeTransition(seconds);
      }

      const morphProgress = shapeTransitionStarted
        ? Math.min(1, (seconds - shapeTransitionStarted) / shapeMorphSeconds)
        : 1;
      const shapeMix = morphProgress * morphProgress * (3 - 2 * morphProgress);
      const shapeScale = Math.max(82, Math.min(108, connectionRadius * .9));
      const shapeRotation = Math.sin(seconds * .18) * .025;
      const rotationCos = Math.cos(shapeRotation);
      const rotationSin = Math.sin(shapeRotation);

      for (let i = 0; i < count; i += 1) {
        let targetX = baseX[i] + Math.sin(seconds * 0.22 + phase[i]) * 3 + (smoothX - width * 0.5) * 0.018 * depth[i];
        let targetY = baseY[i] + Math.cos(seconds * 0.18 + phase[i] * 1.3) * 3 + (smoothY - height * 0.5) * 0.014 * depth[i];
        if (pointerActive && follower[i]) {
          const localX = shapeX[i] + (nextShapeX[i] - shapeX[i]) * shapeMix;
          const localY = shapeY[i] + (nextShapeY[i] - shapeY[i]) * shapeMix;
          const organicOffset = Math.sin(seconds * .7 + phase[i]) * .45;
          targetX = smoothX + (localX * rotationCos - localY * rotationSin) * shapeScale + organicOffset;
          targetY = smoothY + (localX * rotationSin + localY * rotationCos) * shapeScale + organicOffset * .55;
        } else if (pointerActive) {
          const dx = targetX - smoothX;
          const dy = targetY - smoothY;
          const radiusSq = connectionRadius * connectionRadius * 2.8;
          const distanceSq = dx * dx + dy * dy;
          if (distanceSq < radiusSq) {
            const pull = (1 - distanceSq / radiusSq) * 0.1;
            targetX -= dx * pull;
            targetY -= dy * pull;
          }
        }
        const ease = pointerActive && follower[i] ? 0.17 : 0.075;
        x[i] += (targetX - x[i]) * ease;
        y[i] += (targetY - y[i]) * ease;
      }
    };

    const draw = () => {
      ctx.clearRect(0, 0, width, height);
      ctx.beginPath();
      for (let i = 0; i < connectionCount; i += 1) {
        const a = connectionA[i];
        const b = connectionB[i];
        ctx.moveTo(x[a], y[a]);
        ctx.lineTo(x[b], y[b]);
      }
      ctx.strokeStyle = 'rgba(106,223,248,.22)';
      ctx.lineWidth = 0.8;
      ctx.stroke();

      if (pointerActive && followerCount > 1) {
        ctx.beginPath();
        const first = followerIndices[0];
        ctx.moveTo(x[first], y[first]);
        for (let order = 1; order < followerCount; order += 1) {
          const previous = followerIndices[order - 1];
          const i = followerIndices[order];
          const sourceSegment = shapeSegmentIndex[i];
          const previousSourceSegment = shapeSegmentIndex[previous];
          const targetSegment = nextShapeSegmentIndex[i];
          const previousTargetSegment = nextShapeSegmentIndex[previous];
          const sourceBreak = sourceSegment !== previousSourceSegment && isShapeBreak(currentShape, sourceSegment);
          const targetBreak = targetSegment !== previousTargetSegment && isShapeBreak(nextShape, targetSegment);
          if (sourceBreak || targetBreak) ctx.moveTo(x[i], y[i]);
          else ctx.lineTo(x[i], y[i]);
        }
        ctx.strokeStyle = 'rgba(181,247,255,.82)';
        ctx.lineWidth = 3.15;
        ctx.shadowColor = 'transparent';
        ctx.shadowBlur = 0;
        ctx.stroke();
      }

      ctx.beginPath();
      for (let i = 0; i < count; i += 1) {
        const radius = follower[i] && pointerActive ? 2.25 : 1.05 + depth[i] * 0.28;
        ctx.moveTo(x[i] + radius, y[i]);
        ctx.arc(x[i], y[i], radius, 0, Math.PI * 2);
      }
      ctx.fillStyle = 'rgba(168,244,255,.72)';
      ctx.fill();
    };

    const render = (time) => {
      if (!running) return;
      const frameInterval = innerWidth < 1024 ? 1000 / 30 : 1000 / 45;
      if (time - lastFrame >= frameInterval) {
        if (pointerDirty) {
          if (!pointerWasActive || !heroRect) heroRect = hero.getBoundingClientRect();
          pointerX = Math.max(0, Math.min(width, pointerClientX - heroRect.left));
          pointerY = Math.max(0, Math.min(height, pointerClientY - heroRect.top));
          if (!pointerWasActive) {
            smoothX = pointerX;
            smoothY = pointerY;
          }
          pointerActive = true;
          pointerWasActive = true;
          pointerDirty = false;
          stage.style.setProperty('--pointer-x', `${pointerX}px`);
          stage.style.setProperty('--pointer-y', `${pointerY}px`);
          stage.classList.add('is-pointer-active');
        }
        update(time * 0.001);
        if (time - lastConnectionUpdate >= 1000 / 12) {
          rebuildConnections();
          lastConnectionUpdate = time;
        }
        draw();
        lastFrame = time;
      }
      frameId = requestAnimationFrame(render);
    };

    const start = () => {
      if (running || document.hidden || !inViewport) return;
      running = true;
      frameId = requestAnimationFrame(render);
    };
    const stop = () => {
      running = false;
      cancelAnimationFrame(frameId);
    };
    const onVisibility = () => document.hidden ? stop() : start();
    const onPointerMove = (event) => {
      pointerClientX = event.clientX;
      pointerClientY = event.clientY;
      pointerDirty = true;
    };
    const onPointerLeave = () => {
      pointerActive = false;
      pointerWasActive = false;
      pointerDirty = false;
      nextShapeChange = 0;
      shapeTransitionStarted = 0;
      nextShape = currentShape;
      writeShape(currentShape, shapeX, shapeY);
      writeShape(currentShape, nextShapeX, nextShapeY);
      stage.classList.remove('is-pointer-active');
    };

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(stage);
    const viewportObserver = new IntersectionObserver((entries) => {
      inViewport = entries[0].isIntersecting;
      inViewport ? start() : stop();
    }, { rootMargin: '100px', threshold: 0.01 });
    viewportObserver.observe(hero);

    const hasFinePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (hasFinePointer) {
      hero.addEventListener('pointermove', onPointerMove, { passive: true });
      hero.addEventListener('pointerleave', onPointerLeave, { passive: true });
    }
    document.addEventListener('visibilitychange', onVisibility);

    resize();
    draw();
    stage.dataset.fxState = 'ready';

    addEventListener('pagehide', (event) => {
      if (event.persisted) {
        stop();
        return;
      }
      stop();
      resizeObserver.disconnect();
      viewportObserver.disconnect();
      document.removeEventListener('visibilitychange', onVisibility);
      if (hasFinePointer) {
        hero.removeEventListener('pointermove', onPointerMove);
        hero.removeEventListener('pointerleave', onPointerLeave);
      }
      canvas.width = 1;
      canvas.height = 1;
    });
    addEventListener('pageshow', (event) => {
      if (event.persisted) {
        resize();
        start();
      }
    });
  }
}
