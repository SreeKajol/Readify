<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Books from Database</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            text-align: center;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #333;
            margin-top: 30px;
            font-size: 2em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        form {
            margin: 30px auto;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        input[type="text"] {
            width: 280px;
            padding: 10px 15px;
            border: 1px solid #aaa;
            border-radius: 25px;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #4A90E2;
            box-shadow: 0 0 8px rgba(74, 144, 226, 0.4);
        }

        button {
            padding: 10px 20px;
            background-color: #4A90E2;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #357ABD;
            transform: scale(1.05);
        }

        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #4A90E2;
            color: white;
            text-transform: uppercase;
            font-size: 15px;
        }

        tr:hover {
            background-color: #f1f7ff;
        }

        a {
            text-decoration: none;
            color: #4A90E2;
            font-weight: 600;
            transition: 0.2s;
        }

        a:hover {
            color: #2c669d;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            table {
                width: 100%;
                font-size: 14px;
            }

            input[type="text"] {
                width: 200px;
            }
        }
    </style>
</head>
<body>
    <h1>Display Books from Database</h1>

    <form action="{{ url('/search') }}" method="get"> 
        <input type="text" name="search" placeholder="Search by Title or Author">
        <button type="submit">Search</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Published Date</th>
            <th>Genre</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>

        @foreach($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->published_date }}</td>
            <td>{{ $book->genre }}</td>
            <td><a href="{{ url('update/'.$book->id) }}">Update</a></td>
            <td><a href="{{ url('delete/'.$book->id) }}">Delete</a></td>
        </tr>
        @endforeach
    </table>
      <a href="{{ url('/') }}">⬅ Back to Home</a>
</body>
</html>
