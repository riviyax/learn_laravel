<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Worldwide Posts</title>
</head>
<body>

    <div class="posts" style="width: 80%; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        @foreach ($posts as $post)
            <div class="post" style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                <h2>{{ $post->title }}</h2>
                <p>{{ $post->content }}</p>
                <p>by {{ $username[$post->id] }}</p>
            </div>
        @endforeach
    </div>
    
</body>
</html>