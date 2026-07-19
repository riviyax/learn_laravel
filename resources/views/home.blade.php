<h1>Hello World</h1>
<p>Type your name in the URL to create your own page:</p>

<a href="/contact">Contact</a><br>
<a href="/about">About</a><br>

<input type="text" id="nameInput" placeholder="Enter your name">
<button onclick="redirectToNamePage()">Go</button>

<script>
    function redirectToNamePage() {
        const name = document.getElementById('nameInput').value;
        if (name) {
            window.location.href = `/name/${name}`;
        } else {
            alert('Please enter a name.');
        }
    }
</script>