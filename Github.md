# Enviar o projeto para o GitHub

Repositório: `https://github.com/infoexe/Rac.git`

## 1. Criar o repositório local e o primeiro commit

```powershell
cd C:\Rac\rac-laravel\rac-laravel
git init -b main
git add .
git status
```

> Antes de continuar, confirme que **o `.env` não aparece** na lista do `git status`, porque tem as palavras-passe.
> As pastas `vendor/`, `node_modules/` e `public/build/` também não devem aparecer, porque o `.gitignore` já as exclui.

```powershell
git commit -m "Versão inicial"
```

## 2. Ligar ao repositório do GitHub e enviar

```powershell
git remote add origin https://github.com/infoexe/Rac.git
git push -u origin main
```

## 3. Alterações seguintes (dia a dia)

```powershell
git add .
git commit -m "Descrição curta da alteração"
git push
```

## 4. Instalar o projeto noutro computador

```powershell
git clone https://github.com/infoexe/Rac.git
cd Rac
composer install
copy .env.example .env
```

Ajuste no `.env` os valores `DB_USERNAME`, `DB_PASSWORD` e `DB_PORT`. Se o MySQL não estiver em `C:\xampp\mysql\bin\`, defina também `DB_SERVER_BIN`. Depois:

```powershell
npm install
npm run build
php artisan serve
```

O `php artisan serve` gera a `APP_KEY`, arranca o MySQL, cria a base de dados, corre as migrações e faz o seed.
Se a `APP_KEY` for gerada nesse arranque, pare o servidor e volte a correr o `php artisan serve` uma vez.
