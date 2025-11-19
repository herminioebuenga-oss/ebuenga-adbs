<html>
    <head>
        <title>
            {{$title ?? 'Example Website'}}
            <link rel= "stylesheet" href="{{asset ('css/app.css') }}">
        </title>
    </head>
    <body>
        <nav>
            <h3>Welcome to my website</h3>
            <hr>

        </nav>
        {{$slot}}
        <footer>
            <hr>/>
            @ 2025 example.com
        </footer>
    </body>
</html>