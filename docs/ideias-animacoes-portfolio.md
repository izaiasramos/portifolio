# Ideias de animação para o portfólio

Objetivo: aumentar impacto visual e personalidade sem sacrificar acessibilidade, SEO ou Core Web Vitals.

## Princípios de desempenho

- O conteúdo principal, os links e os CTAs permanecem em HTML.
- Efeitos visuais são aprimoramento progressivo, nunca requisito para usar a página.
- Bibliotecas pesadas carregam somente quando a seção está próxima da viewport.
- Animações contínuas pausam fora da viewport e quando a aba fica oculta.
- No DOM, priorizar `transform` e `opacity`.
- Respeitar `prefers-reduced-motion`.
- Manter fallback estático para WebGL, Canvas e animações externas.
- Avaliar cada efeito em celular intermediário antes de mantê-lo.

## 1. Objeto 3D no hero com Three.js

**Conceito:** uma escultura tecnológica abstrata com núcleo geométrico, wireframe, partículas orbitais e resposta sutil ao cursor.

**Interações:**

- Rotação lenta automática.
- Inclinação discreta pelo cursor em desktop.
- Pulso suave do núcleo.
- Cor alinhada à identidade ciano, violeta e rosa.
- Possibilidade futura de alterar a forma ao alternar entre recrutador e cliente.

**Estratégia:** canvas decorativo limitado ao lado direito do hero. Carregamento tardio, sem texturas, sombras ou pós-processamento. O retrato e as órbitas CSS existentes funcionam como fallback.

**Impacto visual:** muito alto.  
**Custo estimado:** médio.  
**Status:** primeira ideia a implementar.

## 2. Rede de partículas interativas

**Conceito:** pontos luminosos que reagem ao cursor, criam profundidade e podem formar o monograma `IB` antes de se dispersar.

**Tecnologia implementada:** Canvas 2D puro, sem bibliotecas externas.

**Limites implementados:**

- 140 partículas entre 760 e 1023 px.
- 200 partículas entre 1024 e 1439 px.
- 260 partículas a partir de 1440 px.
- Uma ou duas conexões por partícula.
- Conexões recalculadas a 12 Hz por grade espacial.
- Renderização limitada a 30 ou 45 FPS e DPR máximo de 1,35.
- Efeito desativado abaixo de 760 px, em economia de dados e com movimento reduzido.

**Comportamento implementado:**

- A escultura, o cristal, os halos e o monograma foram removidos após avaliação visual.
- Os pontos e conectores agora ocupam todo o hero como background, abaixo do conteúdo.
- A rede tem opacidade baixa e máscara mais escura atrás do texto para preservar leitura.
- Um quarto dos pontos acompanha o cursor em pequenas órbitas; os demais recebem atração local e parallax.
- São usados 140, 200 ou 260 pontos conforme a largura, com uma ou duas conexões por partícula.
- Pontos e linhas compartilham um único Canvas 2D; conexões são atualizadas a 12 Hz.
- A rede pausa fora da viewport e quando a aba fica oculta.
- Arrays tipados e conexões são reutilizados durante a animação.

**Impacto visual:** discreto e tecnológico.  
**Custo estimado:** baixo.  
**Status:** implementada como background Canvas 2D do hero, substituindo Three.js.

## 3. Portal de transição entre seções

**Resultado da avaliação:** removido. O anel no limite do hero acrescentava pouco impacto visual em relação ao ruído e à complexidade introduzidos. A rede Canvas permanece sem leitura de scroll adicional.

**Status:** descartada após teste visual.

## 4. Cards de projetos com profundidade 3D

**Conceito implementado:** inclinação leve do card em resposta ao mouse, sem alterar a leitura ou exagerar a perspectiva.

**Implementação:**

- Ativa somente em desktop com mouse ou trackpad de ponteiro fino.
- Limite de aproximadamente 2,5 graus em cada eixo.
- Apenas o card sob o ponteiro é atualizado.
- `getBoundingClientRect()` é calculado uma vez ao entrar no card.
- Atualizações são agrupadas em `requestAnimationFrame` junto ao spotlight.
- Usa somente `transform`, com `will-change` aplicado apenas durante a interação.
- Ao sair, o card retorna suavemente à posição inicial e as variáveis são removidas.
- Desativado com `prefers-reduced-motion` e em dispositivos de toque.

**Status:** reintroduzida em versão sutil e otimizada após a avaliação de desempenho.

## 5. Revelação cinematográfica de textos

**Conceito:** títulos entram por máscaras, linhas recebem atraso progressivo, gradientes atravessam palavras e números contam uma única vez.

**Tecnologias possíveis:** Web Animations API, Motion mini ou GSAP quando houver timelines complexas.

**Preferência implementada:** Web Animations API nativa, sem biblioteca e sem alterar o layout.

**Implementação:**

- Hero revelado em quatro blocos secundários: badge, descrição, ações e provas; o título principal permanece visível no primeiro paint para não atrasar o LCP.
- Cabeçalhos abaixo da dobra animam kicker, título e texto em sequência.
- Simulador, sobre, agenda e contato também recebem a sequência.
- Desktop combina máscara, `transform` e opacidade.
- Cada grupo anima uma vez via `IntersectionObserver`.
- O maior atraso do hero é 250ms e `will-change` é removido ao final.
- No mobile, sem suporte a WAAPI/IntersectionObserver ou com movimento reduzido, o conteúdo permanece estático e visível.

**Impacto visual:** alto.  
**Custo estimado:** muito baixo.  
**Status:** implementada na proposta 07.

## 6. Diagrama técnico em SVG

**Conceito:** mostrar o avanço do projeto em quatro etapas fáceis de entender: `Conversa → Proposta → Construção → Entrega`.

**Tecnologia implementada:** SVG, CSS e JavaScript nativo.

**Implementação:**

- Um único fluxo visual acompanha as mesmas quatro etapas explicadas na seção.
- Textos curtos informam o que acontece em cada etapa, sem siglas ou termos técnicos.
- Uma linha colorida percorre o caminho uma única vez e acende cada etapa em sequência.
- A lista HTML permanece visível e mantém a ordem e as descrições acessíveis.
- Em telas de até 720px, o desenho dá lugar a cartões verticais legíveis.
- `IntersectionObserver` ativa uma vez e desconecta o alvo; não há animação contínua.
- Movimento reduzido e ausência de suporte exibem o estado final estático.

**Impacto visual:** alto.  
**Custo estimado:** muito baixo.  
**Status:** implementada na seção de processo da proposta 07.

## 7. Terminal interativo

**Conceito:** terminal funcional com comandos como `about`, `stack`, `experience`, `projects`, `contact` e `hire`.

**Interações:** autocompletar, histórico pelas setas e navegação para seções do portfólio.

**Impacto na personalidade:** muito alto.  
**Custo estimado:** baixo.

## 8. Cursor magnético e microinterações

**Conceito:** botões atraem sutilmente o cursor, links recebem sublinhado animado e cases mostram um estado visual de abertura.

**Tecnologia:** JavaScript nativo, `requestAnimationFrame`, `transform` e `opacity`.

**Cuidados:** preservar cursor padrão, foco pelo teclado e áreas de clique.

**Impacto visual:** médio.  
**Custo estimado:** muito baixo.

## 9. Ilustrações Lottie ou Rive

**Conceito:** pequenas animações vetoriais para ícones, assinatura visual, fluxo de automação ou sucesso do formulário.

**Estratégia:** usar somente quando uma ilustração justificar o runtime. Preferir SVG/CSS para animações simples e carregar o player sob demanda.

**Impacto visual:** médio a alto.  
**Custo estimado:** médio.

## Combinação recomendada

1. Canvas 2D para a rede ambiente do hero.
2. Web Animations API para entradas de texto.
3. CSS 3D nos projetos.
4. SVG animado no processo.
5. Terminal interativo como elemento de personalidade.

As ideias devem ser implementadas e medidas individualmente. Uma nova biblioteca só entra quando o efeito não puder ser entregue de forma mais leve com CSS, SVG, Canvas ou JavaScript nativo.

## Orçamento técnico inicial

| Recurso | Limite recomendado |
|---|---:|
| JavaScript adicional comprimido | até 80 KB por experiência carregada sob demanda |
| Canvas simultâneo | 1 |
| Partículas no hero | até 260 |
| Conexões por partícula | até 2 |
| Pixel ratio | até 1,5 |
| FPS desktop | até 60 |
| FPS em dispositivos limitados | 30 ou fallback |
| Animações fora da viewport | 0 |
| Alterações de layout por frame | 0 |

## Critérios para manter uma animação

- Não bloqueia LCP nem interação inicial.
- Não causa CLS.
- Não impede leitura, navegação por teclado ou leitores de tela.
- Mantém conteúdo completo sem JavaScript.
- Pausa quando invisível.
- Tem fallback para WebGL indisponível e movimento reduzido.
- Não cria regressão relevante no Lighthouse mobile.
