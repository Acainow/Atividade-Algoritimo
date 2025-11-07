🧾 Relatório Técnico – Cadastro de Pessoas do IFTO

Aluno: Gabriel Aquino Carvalho Rodrigues

Disciplina: Algoritmos e Programação Orientada a Objetos

Instituição: IFTO

🎯 Objetivo

Desenvolver uma aplicação em PHP orientado a objetos para cadastrar pessoas que frequentam o campus do IFTO.
O sistema permite registrar estudantes, professores, servidores e visitantes, simulando um banco de dados com a variável $pessoaIFTO.

⚙️ Processo de Desenvolvimento

Primeiro, criei uma classe principal Pessoa com os atributos básicos (nome, CPF, e-mail).
Depois, fiz as subclasses:

Estudante → adiciona o curso.

Professor e Servidor → têm função e salário.

Visitante → usa apenas os dados básicos.

Foi criada uma página de cadastro simples com PHP e HTML.
Quando o usuário preenche o formulário, o sistema cria um objeto do tipo selecionado e guarda na variável $pessoaIFTO.
A mesma página mostra a lista das pessoas cadastradas logo abaixo.

🚧 Desafios e Soluções

O maior desafio foi fazer a herança funcionar direito e evitar repetir código.
Resolvi isso chamando o construtor da classe Pessoa dentro das subclasses.
Outro ponto foi manter a variável $pessoaIFTO global para que os cadastros não fossem perdidos ao atualizar a página.

🧰 Recursos e Ferramentas

PHP 8 para o código.

HTML/CSS para o layout.

XAMPP como servidor local.

GitHub para versionar e guardar o projeto.

✅ Conclusão

O projeto ajudou a entender melhor herança e orientação a objetos.
Mesmo sendo simples, ele mostra como organizar o código e simular um CRUD funcional sem precisar de banco de dados real.
