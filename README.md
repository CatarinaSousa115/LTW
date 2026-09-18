# EUREKA - Plataforma de Tutoria Online

[English Version](README_EN.md)

> Um ecossistema de tutoria online que liga tutores e tutorandos para sessões de aprendizagem personalizadas.

## Autores

| Nome                            | E-Mail                   | Nota |
| ------------------------------- | ------------------------ | ---- |
| Ana Catarina Monteiro de Sousa  | up202306419@edu.fe.up.pt | 17.2 |
| Matilde de Sá Nogueira de Sousa | up202305502@edu.fe.up.pt | 17.2 |
| Vitor de Sá Carneiro Bizarro    | up202007888@edu.fe.up.pt | 16.2 |

## Contexto Académico

- **Unidade Curricular:** LTW (Laboratório de Tecnologias Web)
- **Instituição:** FEUP — Faculdade de Engenharia da Universidade do Porto
- **Ano/Semestre:** 2024/2025 — 2.º semestre
- **Nota obtida:** 17.2 / 20.0

## Descrição

**EUREKA** é um ecossistema completo de tutoria online, pensado para fazer a ponte entre o conhecimento académico e as necessidades dos estudantes. Desenvolvida no âmbito da unidade curricular de LTW, a plataforma permite aos tutores partilhar o seu conhecimento em diversas áreas, oferecendo aos tutorandos uma interface simples para descobrir, reservar e frequentar sessões de aprendizagem personalizadas.

Os principais destaques arquitetónicos incluem um sistema robusto de gestão de sessões, uma infraestrutura de mensagens segura para coordenação entre utilizadores, e um sistema de avaliações transparente que garante um elevado padrão educativo. Desde matemática avançada a artes criativas, o EUREKA fornece as ferramentas necessárias para uma experiência de aprendizagem eficaz e flexível.

### Funcionalidades

**Utilizador:**

- [x] Registar uma nova conta.
- [x] Iniciar e terminar sessão.
- [x] Editar o perfil, incluindo nome, username, password e email.

**Freelancers (tutores):**

- [x] Listar novos serviços, com detalhes como categoria, preço, tempo de entrega e descrição, além de imagens ou vídeos.
- [x] Acompanhar e gerir os serviços oferecidos.
- [x] Responder a pedidos de clientes sobre os seus serviços e propor ofertas personalizadas, se necessário.
- [x] Marcar serviços como concluídos após a entrega.

**Clientes (tutorandos):**

- [x] Explorar serviços usando filtros como categoria, preço e classificação.
- [x] Contactar freelancers para tirar dúvidas ou pedir encomendas personalizadas.
- [x] Contratar freelancers e avançar para o checkout (simulação do processo de pagamento).
- [x] Deixar classificações e avaliações para serviços concluídos.

**Administradores:**

- [x] Promover um utilizador a administrador.
- [ ] Introduzir novas categorias de serviços e outras entidades relevantes.
- [x] Supervisionar e garantir o bom funcionamento de todo o sistema.

## Tecnologias Utilizadas

- **Backend:** PHP
- **Base de dados:** SQLite
- **Frontend:** CSS puro, JavaScript
- **Estilo:** CSS personalizado com foco em responsividade

## Estrutura do Projeto

```text
.
├── database/
│   ├── create.sql          # Definição do esquema
│   ├── database.db         # Base de dados SQLite
│   ├── migrate.sql         # Migrações
│   ├── populate.sql        # Dados iniciais
│   ├── setup.sh            # Script de configuração
│   ├── setup_clean.sh      # Script de configuração (reset)
│   └── triggers.sql        # Triggers da base de dados
├── private/                # Código PHP não exposto diretamente
│   ├── admin/              # Funcionalidades de administração (revisão de candidaturas, gestão de sessões e avaliações, pagamentos, elevação de utilizadores)
│   ├── tutee/               # Funcionalidades do tutorando (chat, mensagens, pagamentos, perfil, horário)
│   ├── auth.php
│   ├── createSession.php
│   ├── dashboard.php
│   ├── db.php
│   ├── editSession.php
│   ├── index.php
│   ├── mySessions.php
│   ├── subscribe.php
│   └── tutors.json
├── public/                 # Recursos públicos
│   ├── images/             # Imagens (candidaturas, página principal, sessões, tutores)
│   ├── js/                 # Scripts do frontend (autocomplete, relógio, filtros, header)
│   ├── pages/               # Páginas PHP/HTML (login, signup, sessões, perfis, candidatura a tutor, etc.)
│   ├── style/               # Folhas de estilo CSS por página/componente
│   └── tutors.json
├── index.html
├── start-server.sh          # Script para arrancar o servidor
├── update_passwords.php
└── README.md
```

## Requisitos

- PHP (com o servidor de desenvolvimento embutido)
- SQLite 3

## Como Compilar / Executar

### 1. Inicializar a base de dados

```bash
sqlite3 database/database.db < database/create.sql
sqlite3 database/database.db < database/populate.sql
```

### 2. Iniciar o servidor PHP

```bash
php -S localhost:9000
```

Depois abrir `http://localhost:9000` no browser.

## Como Usar

Iniciar sessão com uma das contas pré-criadas abaixo para explorar a plataforma como tutorando, tutor ou administrador.

### Credenciais

- **Admin:** `bob@example.com` / `pass123`
- **Tutor:** `alice@example.com` / `pass123`
- **Tutorando:** `david@example.com` / `pass123`

## Notas Adicionais

O papel de administrador suporta atualmente a promoção de utilizadores e a supervisão do sistema; a adição de novas categorias de serviços e outras entidades através do painel de administração ainda não está implementada.
