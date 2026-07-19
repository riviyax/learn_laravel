<h1>Welcome to Our Site</h1>

@auth
    <p>You're logged in</p>
    <div class="post-section">
        <h2>Create a New Post</h2>
        <form action="/create-post" method="POST">
            @csrf
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required><br><br>

            <label for="content">Content:</label>
            <textarea id="content" name="content" required></textarea><br><br>

            <button type="submit">Create Post</button>
        </form>
    </div>

    <br><br>

    <div class="post-list">
        <h2>All Posts</h2>
        @foreach ($posts as $post)

        <div class="post" style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->content }}</p>
            <p>By: {{ $user->name }}</p>
        </div>
        @endforeach
    </div>

    <br><br>
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
@else
    <a href="/login">Login</a> | <a href="/register">Register</a>
    <p>You're not logged in</p>
@endauth
