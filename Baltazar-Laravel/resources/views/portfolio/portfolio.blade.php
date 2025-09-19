@extends('layouts.app')

@section('title', 'Portfolio - Gabrielle Rae M. Baltzar')

@section('content')
<div class="section">
    <h1><span class="emoji">💼</span>My Portfolio</h1>
    
    <div style="background: white; border: 2px solid black; padding: 30px; border-radius: 20px; margin: 20px 0; box-shadow: 0 8px 16px rgba(0,0,0,0.3);">
        <h2 style="color: black; text-align: center; margin-bottom: 30px;">Projects & Achievements</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin: 30px 0;">
            <div style="background: #f5f5f5; border: 2px solid black; padding: 25px; border-radius: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.3); transition: all 0.3s ease;">
                <span style="font-size: 3em; display: block; text-align: center; margin-bottom: 15px;">🛍️</span>
                <h3 style="color: black; text-align: center; margin-bottom: 15px;">Gadgeticity Catalog</h3>
                <p style="color: black; margin: 10px 0;">Interactive PHP catalog with dynamic animations and product management features.</p>
                <div style="background: black; color: white; padding: 10px; border-radius: 10px; margin: 15px 0; text-align: center;">
                    <strong>Technologies: PHP, HTML5, CSS3, JavaScript</strong>
                </div>
            </div>
            
            <div style="background: #f5f5f5; border: 2px solid black; padding: 25px; border-radius: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.3); transition: all 0.3s ease;">
                <span style="font-size: 3em; display: block; text-align: center; margin-bottom: 15px;">🏠</span>
                <h3 style="color: black; text-align: center; margin-bottom: 15px;">Community Portal Dashboard</h3>
                <p style="color: black; margin: 10px 0;">User dashboard with dynamic content, authentication levels, and notification systems.</p>
                <div style="background: black; color: white; padding: 10px; border-radius: 10px; margin: 15px 0; text-align: center;">
                    <strong>Technologies: PHP, CSS Animations, User Management</strong>
                </div>
            </div>
            
            <div style="background: #f5f5f5; border: 2px solid black; padding: 25px; border-radius: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.3); transition: all 0.3s ease;">
                <span style="font-size: 3em; display: block; text-align: center; margin-bottom: 15px;">🌐</span>
                <h3 style="color: black; text-align: center; margin-bottom: 15px;">Portfolio Website</h3>
                <p style="color: black; margin: 10px 0;">Personal portfolio built with Laravel framework featuring responsive design and smooth animations.</p>
                <div style="background: black; color: white; padding: 10px; border-radius: 10px; margin: 15px 0; text-align: center;">
                    <strong>Technologies: Laravel, Blade, PHP, CSS3</strong>
                </div>
            </div>
        </div>

        <div style="background: black; color: white; padding: 30px; border-radius: 15px; margin: 30px 0; border: 2px solid white; text-align: center;">
            <h3 style="color: white; margin-bottom: 20px;"><span class="emoji">🎯</span>Academic Projects</h3>
            <p style="color: white; font-size: 1.2em; margin: 15px 0;">
                These projects represent my journey through the BSIT-204 curriculum at Global Reciprocal Colleges.
            </p>
            <p style="color: white; font-size: 1.1em; margin: 15px 0;">
                Each project demonstrates different aspects of web development, from basic PHP programming to advanced Laravel framework implementation.
            </p>
        </div>

        <div style="background: #f5f5f5; padding: 25px; border-radius: 15px; border: 2px solid black; margin: 30px 0;">
            <h3 style="color: black; margin-bottom: 20px; text-align: center;"><span class="emoji">🏆</span>Skills Demonstrated</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div style="background: white; padding: 15px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <span style="font-size: 2em;">⚡</span>
                    <p style="color: black; margin: 10px 0;"><strong>Dynamic Animations</strong></p>
                </div>
                <div style="background: white; padding: 15px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <span style="font-size: 2em;">📱</span>
                    <p style="color: black; margin: 10px 0;"><strong>Responsive Design</strong></p>
                </div>
                <div style="background: white; padding: 15px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <span style="font-size: 2em;">🎨</span>
                    <p style="color: black; margin: 10px 0;"><strong>Creative Styling</strong></p>
                </div>
                <div style="background: white; padding: 15px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <span style="font-size: 2em;">⚙️</span>
                    <p style="color: black; margin: 10px 0;"><strong>Backend Logic</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection