@extends('layouts.app')

@section('title', 'Home - Gabrielle Rae M. Baltzar')

@section('content')
<div class="section">
    <h1><span class="emoji">🌟</span>Welcome to My Portfolio!</h1>
    <div style="text-align: center; padding: 40px; background: white; border: 2px solid black; border-radius: 20px; margin: 30px 0; box-shadow: 0 8px 16px rgba(0,0,0,0.3);">
        <h2 style="font-size: 2.5em; margin: 20px 0; color: black;">Gabrielle Rae M. Baltzar</h2>
        <div style="background: black; color: white; padding: 15px; border-radius: 15px; margin: 20px 0; border: 2px solid white;">
            <h3 style="margin: 10px 0; font-size: 1.5em; color: white;">BSIT-204</h3>
            <p style="font-size: 1.2em; margin: 10px 0; color: white;">2nd Year Student</p>
            <p style="font-size: 1.1em; margin: 10px 0; color: white;">Bachelor of Science in Information Technology</p>
            <p style="font-size: 1.1em; margin: 10px 0; color: white;">Global Reciprocal Colleges</p>
        </div>
        <p style="font-size: 1.3em; margin: 30px 0; color: black; font-style: italic;">
            "Passionate about technology and dedicated to learning the latest in Information Technology!"
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">
        <div style="background: white; border: 2px solid black; padding: 25px; border-radius: 20px; text-align: center; box-shadow: 0 6px 12px rgba(0,0,0,0.3); transition: all 0.3s ease;">
            <span style="font-size: 3em;">💻</span>
            <h3 style="color: black; margin: 15px 0;">Tech Enthusiast</h3>
            <p style="color: black;">Exploring the world of programming and web development</p>
        </div>
        <div style="background: white; border: 2px solid black; padding: 25px; border-radius: 20px; text-align: center; box-shadow: 0 6px 12px rgba(0,0,0,0.3); transition: all 0.3s ease;">
            <span style="font-size: 3em;">🎓</span>
            <h3 style="color: black; margin: 15px 0;">Student Life</h3>
            <p style="color: black;">Currently pursuing my degree in Information Technology</p>
        </div>
        <div style="background: white; border: 2px solid black; padding: 25px; border-radius: 20px; text-align: center; box-shadow: 0 6px 12px rgba(0,0,0,0.3); transition: all 0.3s ease;">
            <span style="font-size: 3em;">🚀</span>
            <h3 style="color: black; margin: 15px 0;">Future Ready</h3>
            <p style="color: black;">Building skills for a successful career in IT</p>
        </div>
    </div>
</div>
@endsection