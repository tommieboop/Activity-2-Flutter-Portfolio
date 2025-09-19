<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gabrielle Rae M. Baltazar - Portfolio')</title>
    <style>
        @keyframes blackWhiteAnimation {
            0% { background-color: white; }
            50% { background-color: black; }
            100% { background-color: white; }
        }
        
        @keyframes textColorAnimation {
            0% { color: black; }
            50% { color: white; }
            100% { color: black; }
        }
        
        @keyframes cardAnimation {
            0% { background-color: #f5f5f5; border: 2px solid black; }
            50% { background-color: #333; border: 2px solid white; }
            100% { background-color: #f5f5f5; border: 2px solid black; }
        }
        
        @keyframes navAnimation {
            0% { background-color: black; }
            50% { background-color: white; }
            100% { background-color: black; }
        }
        
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            animation: blackWhiteAnimation 10s infinite;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            transition: all 0.5s ease;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            animation: cardAnimation 10s infinite;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            overflow: hidden;
            margin-top: 20px;
            transition: all 0.5s ease;
        }
        
        .navbar {
            animation: navAnimation 10s infinite;
            padding: 15px 0;
            text-align: center;
            border-bottom: 3px dashed;
            border-color: white;
            transition: all 0.5s ease;
        }
        
        .navbar a {
            display: inline-block;
            background: white;
            color: black;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 25px;
            margin: 5px 10px;
            font-weight: bold;
            border: 2px solid black;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            animation: blackWhiteAnimation 10s infinite;
        }
        
        .navbar a:hover {
            transform: translateY(-2px);
            background: black;
            color: white;
            border: 2px solid white;
            box-shadow: 0 6px 12px rgba(0,0,0,0.5);
        }
        
        .navbar a.active {
            background: black;
            color: white;
            border: 2px solid white;
        }
        
        .navbar a[href*="home"] {
            color: black !important;
            animation: none !important;
        }
        
        .header {
            background: black;
            animation: blackWhiteAnimation 10s infinite;
            text-align: center;
            padding: 30px;
            transition: all 0.5s ease;
        }
        
        .header h1 {
            margin: 0;
            font-size: 2.5em;
            animation: textColorAnimation 10s infinite;
            transition: all 0.5s ease;
        }
        
        .section {
            padding: 30px;
            border-bottom: 3px dashed black;
            animation: textColorAnimation 10s infinite;
            transition: all 0.5s ease;
        }
        
        .section h1 {
            font-size: 2em;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .footer {
            background: black;
            animation: blackWhiteAnimation 10s infinite;
            text-align: center;
            padding: 20px;
            transition: all 0.5s ease;
        }
        
        .footer h3, .footer p {
            animation: textColorAnimation 10s infinite;
            transition: all 0.5s ease;
            margin: 10px 0;
        }
        
        .emoji {
            font-size: 1.5em;
            margin-right: 10px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .navbar a {
                margin: 3px 5px;
                padding: 8px 15px;
                font-size: 0.9em;
            }
            
            .header h1 {
                font-size: 2em;
            }
            
            .section {
                padding: 20px;
            }
            
            .section h1 {
                font-size: 1.7em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><span class="emoji">🌟</span>Gabrielle Rae M. Baltazar<span class="emoji">🌟</span></h1>
        </div>
        
        <nav class="navbar">
            <a href="{{ route('home') }}" class="{{ Route::currentRouteName() == 'home' ? 'active' : '' }}">
                <span class="emoji">🏠</span>Home
            </a>
            <a href="{{ route('about') }}" class="{{ Route::currentRouteName() == 'about' ? 'active' : '' }}">
                <span class="emoji">👤</span>About
            </a>
            <a href="{{ route('portfolio') }}" class="{{ Route::currentRouteName() == 'portfolio' ? 'active' : '' }}">
                <span class="emoji">💼</span>Portfolio
            </a>
            <a href="{{ route('contact') }}" class="{{ Route::currentRouteName() == 'contact' ? 'active' : '' }}">
                <span class="emoji">📧</span>Contact
            </a>
        </nav>
        
        @yield('content')
        
        <div class="footer">
            <h3><span class="emoji">✨</span>Thank you for visiting my portfolio!<span class="emoji">✨</span></h3>
            <p>BSIT-204 | Global Reciprocal Colleges | Bachelor of Science in Information Technology</p>
        </div>
    </div>
</body>
</html>