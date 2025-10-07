# Sistema de Leitura de Leads - NavalShore 

## 📋 Sobre o Projeto

Sistema web desenvolvido para gerenciamento de leads em eventos e feiras, especialmente projetado para a **18º Edição NavalShore - Conferência da Indústria Naval e Offshore**. O sistema permite que expositores façam a leitura de códigos QR de visitantes, gerenciem seus contatos e exportem relatórios em Excel.

## 🏢 Desenvolvido por

**Trio Interativa**  
**Desenvolvedor:** Plínio Cruz - Programador/Analista Full Stack

## 🚀 Funcionalidades

### ✨ Principais Recursos

- **Autenticação de Expositores**: Sistema de login por código de acesso
- **Leitura de QR Code**: Interface para leitura de códigos QR dos visitantes
- **Gestão de Contatos**: Lista completa dos leads capturados
- **Sistema de Avaliação**: Classificação por estrelas (1-5) para cada contato
- **Observações**: Campo para anotações sobre cada lead
- **Exportação para Excel**: Relatórios detalhados em formato XLSX
- **Interface Responsiva**: Design adaptável para dispositivos móveis
- **Integração WhatsApp**: Links diretos para contato via WhatsApp

### 📱 Fluxo de Uso

1. **Login**: Expositor insere código de acesso
2. **Menu Principal**: Escolha entre "Minha Lista" ou "Ler Código"
3. **Leitura**: Captura QR codes dos visitantes via câmera ou input manual
4. **Gestão**: Visualização, classificação e exclusão de contatos
5. **Exportação**: Download de planilha Excel com todos os dados

## 🛠️ Tecnologias Utilizadas

### Backend
- **PHP 7+** - Linguagem principal
- **MySQL** - Banco de dados
- **SimpleXLSXGen** - Geração de arquivos Excel

### Frontend
- **HTML5/CSS3** - Estrutura e estilização
- **Bootstrap 4** - Framework CSS responsivo
- **JavaScript/jQuery** - Interatividade
- **Font Awesome** - Ícones
- **QR Code Reader** - Biblioteca para leitura de QR codes

### Bibliotecas Específicas
- **jQuery UI** - Componentes de interface
- **jQuery Validate** - Validação de formulários
- **jQuery Masked Input** - Máscaras para campos
- **Zebra Datepicker** - Seletor de datas

## 📁 Estrutura do Projeto

```
leitor/
├── 📄 index.php              # Página de login
├── 📄 passo01.php            # Menu principal do expositor
├── 📄 leitura.php            # Interface de leitura QR
├── 📄 entrada.php            # Processamento de códigos
├── 📄 passo02.php            # Lista de contatos
├── 📄 ficha.php              # Avaliação de contatos
├── 📄 class_label.php        # Classes de labels
├── 📄 hermes_func.php        # Funções auxiliares
├── 📄 lvn_fnc.php            # Conexão com banco de dados
├── 📄 SimpleXLSXGen.php      # Geração de Excel
├── 🎨 meu_estilo.css         # Estilos customizados
├── 📁 js/                    # Bibliotecas JavaScript
├── 📁 imagens/               # Assets visuais
├── 📁 excel/                 # Arquivos Excel gerados
└── 📁 demo/                  # Demonstrações e exemplos
```

## ⚙️ Configuração e Instalação

### Pré-requisitos
- Servidor web (Apache/Nginx)
- PHP 7.0+
- MySQL 5.7+
- Extensões PHP: mysqli, mbstring

### Configuração do Banco de Dados

1. Configure as credenciais em `lvn_fnc.php`:
```php
$host = "seu_host_mysql";
$user = "seu_usuario";
$pass = "sua_senha";
$db = "nome_do_banco";
```

2. Estrutura das tabelas principais:
   - `empresa` - Dados dos expositores
   - `cadastrogeral` - Informações dos visitantes
   - `contatos` - Relacionamento expositor-visitante

### Instalação

1. Clone o repositório
2. Configure as credenciais do banco de dados
3. Ajuste permissões da pasta `excel/` para escrita
4. Configure o servidor web apontando para o diretório

## 🔧 Configurações Importantes

### Segurança
- Sanitização de inputs com `addslashes()`
- Validação de sessões em todas as páginas
- Verificação de códigos válidos

### Performance
- Consultas SQL otimizadas
- Geração de Excel sob demanda
- Cache de sessões

## 📊 Funcionalidades Avançadas

### Sistema de Avaliação
- Interface visual com estrelas
- Persistência das avaliações no banco
- Campo de observações customizáveis

### Exportação Excel
- Relatório completo com todos os dados
- Formatação profissional
- Download direto pelo navegador

### Integração Externa
- Links para WhatsApp automáticos
- Formatação de telefones brasileiros
- Suporte a códigos internacionais

## 📱 Compatibilidade

- ✅ Chrome/Chromium
- ✅ Firefox
- ✅ Safari
- ✅ Edge
- ✅ Dispositivos móveis Android/iOS

## 🔗 Links Úteis

- **Site Oficial**: [navalshore.com.br](https://www.navalshore.com.br/)
- **Contato**: navalshore@navalshore.com.br
- **Facebook**: [facebook.com/navalshore.feira](https://www.facebook.com/navalshore.feira)
- **LinkedIn**: [linkedin.com/company/navalshore](https://www.linkedin.com/company/navalshore)

## 📝 Licença

Este projeto foi desenvolvido especificamente para o evento NavalShore pela Trio Interativa.

## 👨‍💻 Desenvolvedor

**Plínio Cruz**  
*Programador/Analista Full Stack*  
**Trio Interativa**

---

### 🏆 Características Técnicas

- **Arquitetura**: MVC simplificada
- **Padrão**: Responsivo mobile-first
- **Banco**: Relacionamentos otimizados
- **Segurança**: Validações server-side
- **UX/UI**: Interface intuitiva e moderna

### 📈 Estatísticas do Projeto

- **Linguagem Principal**: PHP (85%)
- **Frontend**: HTML/CSS/JS (15%)
- **Linhas de Código**: ~2000+
- **Arquivos**: 20+ arquivos principais

---

*Desenvolvido com ❤️ por Plínio Cruz - Trio Interativa para NavalShore 2024*