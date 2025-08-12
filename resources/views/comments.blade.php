<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">
  <h2>comments Table</h2>
 
  <table class="table">
    <thead>
      <tr>
          <th>Id</th>
          <th>PostId</th>
        <th>author</th>
        <th>comment</th>
      </tr>
    </thead>
    <tbody>
    @foreach($comments as $comment)
    <tr>
               <td>{{$comment->id}}</td>
               <td>{{$comment->post_id}}</td>
              <td>{{$comment->author}}</td>
              <td>{{$comment->body}}</td>
           </tr>
    @endforeach
    </tbody>
  </table>
</div>
</body>
</html>
