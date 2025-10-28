<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book List Application</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      color: #333;
    }

    .container {
      background: #fff;
      width: 90%;
      max-width: 480px;
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .container:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    h1 {
      font-size: 1.8rem;
      margin-bottom: 20px;
      color: #2C2C54;
    }

    p {
      margin-bottom: 15px;
    }

    a {
      display: inline-block;
      width: 80%;
      padding: 12px 20px;
      margin: 10px 0;
      border-radius: 10px;
      background: linear-gradient(135deg, #6C63FF, #48B1BF);
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    a:hover {
      background: linear-gradient(135deg, #48B1BF, #6C63FF);
      transform: scale(1.05);
    }

    footer {
      margin-top: 25px;
      font-size: 0.85rem;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>📚 Welcome to the Book List App</h1>
    <p>Manage your personal library easily — add, view, and organize books effortlessly.</p>
    <a href="{{ url('/add') }}">➕ Add a New Book</a>
    <a href="{{ url('/view') }}">📖 View All Books</a>
    <footer>Made with ❤️ using Laravel</footer>
  </div>
</body>
</html>
