<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update Book Info</title>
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
    }

    .form-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      width: 90%;
      max-width: 450px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .form-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    h1 {
      color: #2C2C54;
      margin-bottom: 25px;
      font-size: 1.8rem;
    }

    form {
      display: flex;
      flex-direction: column;
      align-items: stretch;
    }

    label {
      text-align: left;
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
    }

    input[type="text"],
    input[type="date"] {
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      outline: none;
      margin-bottom: 15px;
      font-size: 1rem;
      transition: border 0.3s ease;
    }

    input:focus {
      border-color: #6C63FF;
      box-shadow: 0 0 5px rgba(108, 99, 255, 0.4);
    }

    button {
      background: linear-gradient(135deg, #48B1BF, #6C63FF);
      border: none;
      padding: 12px;
      border-radius: 10px;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    button:hover {
      background: linear-gradient(135deg, #6C63FF, #48B1BF);
      transform: scale(1.05);
    }

    a {
      display: inline-block;
      margin-top: 20px;
      color: #6C63FF;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    a:hover {
      color: #48B1BF;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1>✏️ Update Book Info</h1>

    <form action="{{ url('updateSubmit/'.$book->id) }}" method="POST">
      @csrf

      <label for="title">Book Title:</label>
      <input type="text" id="title" name="title" value="{{ $book->title }}" required />

      <label for="author">Author:</label>
      <input type="text" id="author" name="author" value="{{ $book->author }}" required />

      <label for="published_date">Published Date:</label>
      <input type="date" id="published_date" name="published_date" value="{{ $book->published_date }}" required />

      <label for="genre">Genre:</label>
      <input type="text" id="genre" name="genre" value="{{ $book->genre }}" required />

      <button type="submit">Update Book</button>
    </form>

    <a href="{{ url('/view') }}">⬅ Back to Book List</a>
  </div>
</body>
</html>
