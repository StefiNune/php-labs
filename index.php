<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Feedback Form</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .header {
      display: flex;
      align-items: center;
      height: 120px;
      padding: 0 24px;
      background: lightgray;
      position: relative;
    }

    .header-title {
      margin: 0 auto;
    }

    /* ЛОГОТИП БОЛЬШОЙ */
    .logo {
      width: 180px;
      position: absolute;
      left: 32px;
    }

    .main {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 16px;
      flex: 1;
    }

    .footer {
      background: lightgray;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 16px;
    }

    /* ФОРМА */
    .form {
      display: flex;
      flex-direction: column;
      width: 450px;
      max-width: 90%;
    }

    /* КАЖДАЯ ГРУППА ПОЛЯ */
    .form-group {
      width: 100%;
      margin-bottom: 16px;
      display: flex;
      flex-direction: column;
    }

    label {
      margin-bottom: 6px;
      font-weight: 500;
    }

    /* ВСЕ ПОЛЯ ВВОДА ОДИНАКОВЫЕ */
    .field {
      width: 100%;
      padding: 10px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    textarea.field {
      resize: vertical;
      font-family: inherit;
    }

    /* ГРУППА ЧЕКБОКСОВ */
    .checkbox-group {
      display: flex;
      justify-content: flex-start;
      gap: 20px;
      align-items: center;
      width: 100%;
    }

    .checkbox-group label {
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: normal;
      margin-bottom: 0;
    }

    .checkbox-group input {
      width: auto;
    }

    /* КНОПКИ */
    .button-row {
      display: flex;
      gap: 12px;
      margin-top: 8px;
    }

    button, .link-page2 {
      flex: 1;
      text-align: center;
      padding: 10px;
      font-size: 14px;
      cursor: pointer;
      border: none;
      border-radius: 4px;
    }

    button {
      background: #4CAF50;
      color: white;
    }

    button:hover {
      background: #45a049;
    }

    .link-page2 {
      background: #008CBA;
      color: white;
      text-decoration: none;
      display: inline-block;
    }

    .link-page2:hover {
      background: #006994;
    }
  </style>

</head>

<body>

  <header class="header">
    <img class="logo" src="logo.png" alt="Московский Политех">
    <h2 class="header-title">Лабораторная работа - "Feedback Form"</h2>
  </header>

  <main class="main">
    <form class="form" action="https://httpbin.org/post" method="POST">

      <div class="form-group">
        <label for="name">Имя пользователя</label>
        <input class="field" type="text" id="name" name="name" required placeholder="Иван Иванов" />
      </div>

      <div class="form-group">
        <label for="email">E-mail</label>
        <input class="field" type="email" id="email" name="email" required placeholder="example@mail.ru" />
      </div>

      <div class="form-group">
        <label for="type">Тип обращения</label>
        <select class="field" id="type" name="type" required>
          <option value="">- выберите -</option>
          <option value="complaint">Жалоба</option>
          <option value="suggestion">Предложение</option>
          <option value="gratitude">Благодарность</option>
        </select>
      </div>

      <div class="form-group">
        <label for="message">Текст обращения</label>
        <textarea class="field" id="message" name="message" rows="5" required placeholder="Ваше сообщение..."></textarea>
      </div>

      <div class="form-group">
        <label>Вариант ответа</label>
        <div class="checkbox-group">
          <label><input type="checkbox" name="reply[]" value="sms" /> СМС</label>
          <label><input type="checkbox" name="reply[]" value="email" /> E-mail</label>
        </div>
      </div>

      <div class="button-row">
        <button type="submit">Отправить</button>
        <a class="link-page2" href="page2.php">→ Перейти на страницу 2</a>
      </div>

    </form>
  </main>

  <footer class="footer">
    <p>Задание для самостоятельной работы</p>
  </footer>

</body>

</html>