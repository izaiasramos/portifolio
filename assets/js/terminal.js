(function () {
  'use strict';

  const terminal = document.querySelector('[data-terminal]');
  const form = document.getElementById('terminalForm');
  const input = document.getElementById('terminalInput');
  const output = document.getElementById('terminalOutput');
  if (!terminal || !form || !input || !output) return;

  const commandMap = {
    about: {
      target: 'about',
      message: 'Abrindo: quem sou e como trabalho.',
    },
    stack: {
      target: 'skills',
      message: 'Abrindo: tecnologias que uso no dia a dia.',
    },
    experience: {
      target: 'experience',
      message: 'Abrindo: minha experiência profissional.',
    },
    projects: {
      target: 'projects',
      message: 'Abrindo: projetos reais e resultados.',
    },
    contact: {
      target: 'contact',
      message: 'Abrindo: canais de contato e orçamento.',
    },
    hire: {
      target: 'contact',
      message: 'Vamos construir algo? Abrindo o formulário de contato.',
    },
  };
  const commands = Object.keys(commandMap);
  const history = [];
  const historyLimit = 30;
  let historyIndex = 0;
  let draft = '';

  function appendLine(text, className) {
    const line = document.createElement('p');
    line.className = `terminal-line ${className}`;
    line.textContent = text;
    output.appendChild(line);
    output.scrollTop = output.scrollHeight;
  }

  function navigateTo(command) {
    const item = commandMap[command];
    const target = item && document.getElementById(item.target);
    if (!target) {
      appendLine('A seção solicitada não está disponível.', 'terminal-error');
      return;
    }

    appendLine(item.message, 'terminal-result');
    window.setTimeout(function () {
      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', `#${item.target}`);
      }
    }, 120);
  }

  function runCommand(rawCommand) {
    const command = rawCommand.trim().toLowerCase();
    if (!command) return;

    appendLine(command, 'terminal-command');
    if (history[history.length - 1] !== command) {
      history.push(command);
      if (history.length > historyLimit) history.shift();
    }
    historyIndex = history.length;
    draft = '';

    if (!Object.prototype.hasOwnProperty.call(commandMap, command)) {
      appendLine(`Comando não encontrado: ${command}. Disponíveis: ${commands.join(', ')}.`, 'terminal-error');
      return;
    }

    navigateTo(command);
  }

  function autocomplete() {
    const value = input.value.trim().toLowerCase();
    if (!value) {
      appendLine(`Comandos disponíveis: ${commands.join(', ')}.`, 'terminal-hint');
      return true;
    }

    const matches = commands.filter(function (command) {
      return command.indexOf(value) === 0;
    });
    if (matches.length === 0) return false;
    if (matches.length === 1) {
      input.value = matches[0];
      input.setSelectionRange(matches[0].length, matches[0].length);
    } else {
      appendLine(`Sugestões: ${matches.join(', ')}.`, 'terminal-hint');
    }
    return true;
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    const command = input.value;
    input.value = '';
    runCommand(command);
    input.focus();
  });

  input.addEventListener('keydown', function (event) {
    if (event.altKey || event.ctrlKey || event.metaKey) return;

    if (event.key === 'Tab') {
      if (autocomplete()) event.preventDefault();
      return;
    }

    if (event.key === 'ArrowUp') {
      if (!history.length) return;
      event.preventDefault();
      if (historyIndex === history.length) draft = input.value;
      historyIndex = Math.max(0, historyIndex - 1);
      input.value = history[historyIndex];
      input.setSelectionRange(input.value.length, input.value.length);
      return;
    }

    if (event.key === 'ArrowDown') {
      if (!history.length || historyIndex >= history.length) return;
      event.preventDefault();
      historyIndex += 1;
      input.value = historyIndex === history.length ? draft : history[historyIndex];
      input.setSelectionRange(input.value.length, input.value.length);
    }
  });

  terminal.addEventListener('click', function (event) {
    if (event.target.closest('button, input, a')) return;
    input.focus();
  });
})();
