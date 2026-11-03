# SPEC.md --- Ideias para evolução do portfólio com experiência 3D

## 1. Objetivo deste documento

Este arquivo é um ponto de partida para o agente responsável pelo
desenvolvimento/refinamento do meu portfólio.

**Não implementar automaticamente tudo o que estiver aqui.**

A função desta spec é registrar ideias, possibilidades técnicas e
perguntas para que eu e o agente possamos avaliar o que realmente faz
sentido para o portfólio antes de alterar o projeto.

A ideia principal surgiu ao estudar experiências modernas que combinam
HTML/CSS/JavaScript com gráficos 3D, WebGL/WebGPU e, futuramente,
tecnologias como HTML-in-Canvas.

O objetivo não é transformar o portfólio inteiro em um site 3D ou em um
jogo. A preferência inicial é por uma abordagem **híbrida**, mantendo a
experiência web tradicional e adicionando uma experiência 3D pontual,
útil e tecnicamente interessante.

------------------------------------------------------------------------

## 2. Contexto profissional

O portfólio tem como objetivo apresentar meu trabalho como desenvolvedor
Fullstack.

Tecnologias/áreas que fazem parte do meu contexto:

-   HTML
-   CSS
-   JavaScript
-   Node.js
-   PHP
-   APIs
-   Bootstrap
-   Vue/Nuxt/TypeScript/Pinia em projetos específicos
-   Desenvolvimento de landing pages
-   Integrações com APIs
-   Formulários e validações
-   Desenvolvimento de interfaces web
-   Projetos profissionais e projetos próprios

O portfólio deve continuar demonstrando principalmente capacidade real
de desenvolvimento web.

A experiência 3D deve funcionar como **complemento**, e não esconder ou
substituir os projetos reais.

------------------------------------------------------------------------

## 3. Ideia principal

Explorar uma seção do portfólio que combine:

-   HTML/CSS tradicional
-   JavaScript
-   elementos 3D
-   interação com mouse
-   interação com scroll
-   animações
-   projetos reais
-   eventualmente Three.js/WebGL/WebGPU

Conceito inicial:

``` text
PORTFÓLIO TRADICIONAL
        |
        +-- Apresentação
        |
        +-- Sobre
        |
        +-- Tecnologias
        |
        +-- Projetos
        |
        +-- Experiência 3D
        |
        +-- Contato
```

A experiência 3D pode ficar concentrada em uma seção específica.

------------------------------------------------------------------------

## 4. Conceito visual a explorar

Uma possibilidade é criar um pequeno ambiente 3D que represente meu
trabalho como desenvolvedor.

Exemplo conceitual:

``` text
                 PORTFÓLIO

          ┌───────────────────┐
          │                   │
          │      MONITOR      │
          │                   │
          │   PROJETO REAL    │
          │                   │
          │   [VER PROJETO]   │
          │                   │
          └───────────────────┘
                  |
               ambiente
                  3D
```

O ambiente não precisa ser uma sala completa.

Pode ser algo minimalista, como:

-   um monitor;
-   uma tela;
-   cartões flutuantes;
-   objetos geométricos;
-   uma estação de trabalho abstrata;
-   uma interface futurista;
-   elementos que representam código;
-   painéis de projetos;
-   partículas ou iluminação discreta.

O design deve continuar profissional e coerente com um portfólio de
desenvolvedor.

Evitar transformar a página em uma demonstração visual sem propósito.

------------------------------------------------------------------------

## 5. Possibilidade: projetos apresentados em objetos 3D

Uma ideia a investigar:

Cada projeto poderia aparecer associado a um objeto/painel 3D.

Exemplo:

``` text
        ┌──────────────┐
        │   PROJETO 1  │
        │              │
        │  Smart Fit   │
        │              │
        └──────────────┘

        ┌──────────────┐
        │   PROJETO 2  │
        │              │
        │  Let’s Work  │
        │              │
        └──────────────┘
```

Os objetos poderiam:

-   girar levemente;
-   reagir ao mouse;
-   aproximar ao passar o cursor;
-   abrir informações;
-   levar para a página do projeto;
-   mostrar tecnologias utilizadas;
-   mostrar screenshot/preview;
-   abrir o projeto em uma página dedicada.

A interação deve ser simples e intuitiva.

------------------------------------------------------------------------

## 6. Possibilidade: monitor 3D exibindo uma interface

Investigar a possibilidade de criar um monitor 3D dentro da página.

Dentro do monitor poderia aparecer:

-   uma interface de uma landing page;
-   um dashboard;
-   uma página de projeto;
-   um preview interativo;
-   uma representação de um projeto real.

Existem duas abordagens diferentes que devem ser avaliadas:

### A. Conteúdo visual dentro do objeto 3D

O conteúdo pode ser uma imagem, textura ou representação visual.

Vantagem: - mais simples; - maior compatibilidade; - melhor controle de
performance.

Desvantagem: - não é HTML real dentro do objeto.

### B. Conteúdo HTML real integrado à experiência 3D

Investigar tecnologias que permitam combinar DOM/HTML com
Canvas/WebGL/WebGPU.

Aqui entra a ideia de **HTML-in-Canvas**.

Importante:

HTML-in-Canvas deve ser tratado como tecnologia experimental/em evolução
e não como requisito do projeto.

Antes de utilizar, verificar:

-   suporte dos navegadores;
-   compatibilidade;
-   acessibilidade;
-   performance;
-   estabilidade;
-   necessidade de fallback.

------------------------------------------------------------------------

## 7. Possibilidade: seção da LP em 3D

Não é necessário transformar uma landing page inteira em 3D.

Uma ideia mais realista é manter:

``` text
Hero
↓
Sobre
↓
Projetos
↓
Experiência 3D
↓
Contato
```

Apenas a seção de experiência 3D teria elementos WebGL/Three.js.

Outra possibilidade:

``` text
Projeto real
     ↓
Preview tradicional
     ↓
Botão "Explorar em 3D"
     ↓
Experiência 3D
```

Essa abordagem deve ser considerada para não prejudicar performance e
usabilidade.

------------------------------------------------------------------------

## 8. Possibilidade: experiência 3D como demonstração técnica

A experiência pode funcionar como um pequeno laboratório dentro do
portfólio.

Por exemplo:

``` text
"Explore meu trabalho"

       ↓

     [ 3D ]

       ↓

JavaScript
PHP
Node.js
APIs
Frontend
Backend
```

Ao interagir com cada elemento, o usuário poderia descobrir:

-   tecnologia;
-   projeto;
-   descrição;
-   funcionalidades;
-   link;
-   GitHub quando disponível;
-   demonstração.

Isso transforma o 3D em uma forma de navegação/conteúdo, e não apenas
decoração.

------------------------------------------------------------------------

## 9. Tecnologias a investigar

### Primeira etapa

Investigar:

-   Three.js
-   Canvas
-   WebGL
-   JavaScript
-   CSS 3D

### Segunda etapa

Investigar:

-   WebGPU
-   shaders;
-   iluminação;
-   materiais;
-   pós-processamento;
-   otimização.

### Terceira etapa

Investigar:

-   HTML-in-Canvas;
-   integração DOM + Canvas;
-   acessibilidade;
-   interação com elementos HTML dentro de cenas gráficas.

Não assumir que todas essas tecnologias serão utilizadas.

A investigação deve determinar o que realmente vale a pena.

------------------------------------------------------------------------

## 10. Estratégia recomendada de implementação

Começar pequeno.

### Protótipo 1

Criar apenas:

-   uma cena;
-   uma câmera;
-   uma luz;
-   um objeto 3D;
-   uma animação;
-   interação com mouse.

Objetivo: validar se o 3D funciona bem no portfólio.

### Protótipo 2

Adicionar:

-   um monitor/painel;
-   título;
-   projeto;
-   interação;
-   botão.

### Protótipo 3

Adicionar projetos reais.

### Protótipo 4

Avaliar integração mais profunda entre HTML e 3D.

### Protótipo 5

Otimizar:

-   desktop;
-   celular;
-   acessibilidade;
-   carregamento;
-   performance.

------------------------------------------------------------------------

## 11. Performance é requisito

O portfólio precisa continuar rápido.

Não adicionar 3D simplesmente porque é possível.

Avaliar:

-   tamanho dos assets;
-   quantidade de polígonos;
-   quantidade de objetos;
-   FPS;
-   uso de GPU;
-   consumo de memória;
-   carregamento inicial;
-   impacto no LCP;
-   impacto em dispositivos móveis;
-   comportamento em computadores mais fracos.

Considerar carregamento sob demanda.

Exemplo:

``` text
Usuário entra
      ↓
Página normal carrega
      ↓
Usuário chega na seção 3D
      ↓
Recursos 3D são carregados
```

Em vez de obrigar o navegador a carregar toda a experiência 3D
imediatamente.

------------------------------------------------------------------------

## 12. Mobile

A experiência precisa ter estratégia específica para celular.

Não assumir que a experiência desktop pode simplesmente ser reduzida.

Possibilidades:

### Desktop

-   mouse;
-   hover;
-   câmera;
-   movimento;
-   objetos 3D.

### Mobile

-   toque;
-   arrastar;
-   interação simplificada;
-   menor quantidade de objetos;
-   qualidade gráfica reduzida;
-   fallback visual se necessário.

Também considerar a possibilidade de desativar efeitos pesados em
aparelhos com menor capacidade.

------------------------------------------------------------------------

## 13. Acessibilidade

O 3D não pode ser a única forma de acessar as informações.

Exemplo:

Se existe:

``` text
Objeto 3D → Projeto Smart Fit
```

Também deve existir uma alternativa HTML acessível:

``` text
Projeto Smart Fit
Descrição
Tecnologias
Ver projeto
```

O usuário não deve precisar entender ou conseguir manipular 3D para
navegar pelo portfólio.

------------------------------------------------------------------------

## 14. Fallback

Criar uma estratégia para navegadores/dispositivos que não suportem
determinada tecnologia.

Possibilidade:

``` text
Suporta 3D?
     |
   SIM
     ↓
Experiência 3D

   NÃO
     ↓
Interface HTML normal
```

O conteúdo principal deve continuar funcionando.

------------------------------------------------------------------------

## 15. Não fazer

Evitar:

-   transformar todo o site em uma cena 3D;
-   animações excessivas;
-   câmera que dificulta a navegação;
-   texto pequeno dentro de objetos 3D;
-   exigir mouse para acessar conteúdo;
-   depender exclusivamente de WebGL/WebGPU;
-   sacrificar SEO;
-   sacrificar acessibilidade;
-   prejudicar velocidade;
-   criar uma experiência que parece um jogo sem relação com os
    projetos;
-   utilizar tecnologia experimental sem fallback.

------------------------------------------------------------------------

## 16. Perguntas para o agente investigar

Antes de implementar, o agente deve ajudar a responder:

1.  Qual parte do portfólio realmente se beneficia de 3D?
2.  O 3D deve ser decorativo ou funcional?
3.  Faz mais sentido um monitor 3D, cartões 3D ou um ambiente completo?
4.  Three.js é suficiente?
5.  Existe alguma vantagem real em utilizar WebGPU?
6.  HTML-in-Canvas já é viável para o público-alvo?
7.  Como manter acessibilidade?
8.  Como manter SEO?
9.  Como evitar impacto no carregamento?
10. Como criar fallback para celular?
11. Como fazer carregamento sob demanda?
12. Quais projetos reais do portfólio combinam melhor com a experiência?
13. É melhor abrir o projeto real ou mostrar um preview dentro do 3D?
14. É possível manter os elementos HTML reais e utilizar o 3D apenas
    como camada visual?
15. Qual solução entrega a ideia com menor complexidade de manutenção?

------------------------------------------------------------------------

## 17. Ideia de arquitetura

Não definir ainda.

Investigar uma arquitetura semelhante a:

``` text
Portfolio
│
├── HTML/CSS
│
├── JavaScript
│
├── Projects
│
└── 3D Experience
    │
    ├── Scene
    ├── Camera
    ├── Lights
    ├── Objects
    ├── Interactions
    └── Project Data
```

A experiência 3D deve ser modular e isolada do restante do portfólio
sempre que possível.

Isso facilita:

-   manutenção;
-   testes;
-   desativação;
-   fallback;
-   otimização;
-   evolução futura.

------------------------------------------------------------------------

## 18. Princípio importante

O 3D deve demonstrar capacidade técnica, mas não deve parecer uma
tecnologia adicionada apenas para impressionar.

A experiência precisa responder:

> "Por que isso existe?"

Se a resposta for apenas "porque é bonito", reconsiderar.

Se o 3D ajudar a:

-   apresentar projetos;
-   contar a história profissional;
-   demonstrar conhecimento em JavaScript;
-   demonstrar interação;
-   criar uma navegação diferente;
-   apresentar interfaces;
-   demonstrar domínio técnico;

então a ideia merece ser explorada.

------------------------------------------------------------------------

## 19. Possível conceito final

Uma direção a explorar:

### "Meu ambiente de desenvolvimento"

O visitante entra no portfólio normalmente.

Em determinado ponto encontra uma experiência interativa:

``` text
       MEU AMBIENTE DE DESENVOLVIMENTO

                  ┌─────────┐
                  │         │
                  │ PROJETO │
                  │         │
                  └─────────┘
                       |
                  interação
                       |
        ┌──────────────┼──────────────┐
        ↓              ↓              ↓
   Frontend         Backend          APIs
        ↓              ↓              ↓
   Projeto A       Projeto B       Projeto C
```

Cada elemento pode revelar informações reais sobre os projetos.

O ambiente pode ter:

-   monitor;
-   código;
-   painéis;
-   elementos geométricos;
-   iluminação;
-   pequenas animações;
-   transições;
-   interação.

Mas a informação continua disponível em HTML convencional.

------------------------------------------------------------------------

## 20. Relação com HTML-in-Canvas

HTML-in-Canvas deve ser considerado uma **possibilidade futura**, não
uma dependência.

A ideia a investigar é:

``` text
HTML real
    +
Canvas/WebGL/WebGPU
    ↓
Interface HTML dentro de uma experiência gráfica
```

Isso poderia permitir experiências em que:

-   um formulário continua sendo formulário;
-   um botão continua sendo botão;
-   texto continua sendo texto;
-   elementos continuam acessíveis;
-   a interface participa de uma composição 3D.

Porém, antes de utilizar essa tecnologia em produção, validar suporte e
estabilidade.

------------------------------------------------------------------------

## 21. Resultado esperado desta spec

O agente deve usar este documento para:

1.  analisar as ideias;
2.  identificar as que são tecnicamente viáveis;
3.  apontar riscos;
4.  sugerir alternativas;
5.  propor protótipos pequenos;
6.  separar o que pode ser feito hoje do que depende de tecnologias
    experimentais;
7.  preservar o portfólio atual;
8.  evitar mudanças destrutivas;
9.  propor uma arquitetura sustentável;
10. só implementar depois que a direção for definida.

**Esta spec é deliberadamente exploratória.**

Não considerar nenhuma ideia acima como decisão final de design ou
arquitetura.
