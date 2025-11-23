/** @type {import('tailwindcss').Config} */
module.exports = {
  // 1. CONTENT: Esta seção é a mais crucial.
  // Ela informa ao Tailwind onde (quais arquivos) buscar as classes que você usou.
  content: [
   // 1. CAMINHO DAS VIEWS (ARQUIVOS PHP)
    // Isso garante que ele procure classes Tailwind em todos os arquivos .php dentro da pasta Views/
    "./app/Views/**/*.php", 
    // 2. CAMINHO DOS SCRIPTS (ARQUIVOS JS)
    // Isso garante que ele procure classes Tailwind em todos os arquivos .js dentro da pasta public/js/
    "./public/js/**/*.js",

    // Se você tiver outros arquivos (e.g., HTML na raiz):
    "./*.html",
  ],
  
  // 2. THEME: Usado para estender ou substituir o tema padrão do Tailwind.
  theme: {
    extend: {
      // Exemplo: Adicionar uma cor personalizada
      // colors: {
      //   'principal': '#ff5050',
      // },
    },
  },
  
  // 3. PLUGINS: Onde você adiciona plugins do Tailwind.
  plugins: [
    // require('@tailwindcss/forms'), // Exemplo de plugin
  ],
}