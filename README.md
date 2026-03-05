1. Клонирование репозитория
   ```bash
   git clone <your-repo-url>
   cd wiam_test
   ```
2. Запуск контейнеров
   ```bash
   docker-compose up -d --build
   ```
3. Установка зависимостей
   ```bash
   docker-compose exec php composer install
   ```
4. Применение миграций
   ```bash
   docker-compose exec php php yii migrate/up
   ```
5. Проверка работы:\
   После запуска приложение будет доступно по адресу:
   `http://localhost:80`
