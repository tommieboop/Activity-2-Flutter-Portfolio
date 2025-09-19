@extends('layouts.app')

@section('title', 'About - Gabrielle Rae M. Baltzar')

@section('content')
<div class="section">
    <h1><span class="emoji">👤</span>About Me</h1>
    
    <div style="background: white; border: 2px solid black; padding: 30px; border-radius: 20px; margin: 20px 0; box-shadow: 0 8px 16px rgba(0,0,0,0.3);">
        <h2 style="color: black; text-align: center; margin-bottom: 30px;">Getting to Know Gabrielle Rae M. Baltzar</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 30px 0;">
            <div style="background: #f5f5f5; padding: 20px; border-radius: 15px; border: 2px solid black;">
                <h3 style="color: black; margin-bottom: 15px;"><span class="emoji">🎓</span>Education</h3>
                <p style="color: black; font-size: 1.1em; margin: 10px 0;"><strong>Course:</strong> Bachelor of Science in Information Technology</p>
                <p style="color: black; font-size: 1.1em; margin: 10px 0;"><strong>Section:</strong> BSIT-204</p>
                <p style="color: black; font-size: 1.1em; margin: 10px 0;"><strong>Year Level:</strong> 2nd Year Student</p>
                <p style="color: black; font-size: 1.1em; margin: 10px 0;"><strong>School:</strong> Global Reciprocal Colleges</p>
            </div>
            
            <div style="background: #f5f5f5; padding: 20px; border-radius: 15px; border: 2px solid black;">
                <h3 style="color: black; margin-bottom: 15px;"><span class="emoji">💡</span>Interests</h3>
                <ul style="color: black; font-size: 1.1em; list-style: none; padding: 0;">
                    <li style="margin: 10px 0;">💻 Web Development</li>
                    <li style="margin: 10px 0;">📱 Mobile App Development</li>
                    <li style="margin: 10px 0;">🔒 Cybersecurity</li>
                    <li style="margin: 10px 0;">🤖 Artificial Intelligence</li>
                    <li style="margin: 10px 0;">🌐 Network Administration</li>
                </ul>
            </div>
        </div>

        <div style="background: black; color: white; padding: 25px; border-radius: 15px; margin: 30px 0; border: 2px solid white; text-align: center;">
            <h3 style="color: white; margin-bottom: 20px;"><span class="emoji">🎯</span>My Goals</h3>
            <p style="color: white; font-size: 1.2em; margin: 15px 0;">
                As a dedicated BSIT student, I'm committed to mastering the latest technologies and 
                developing practical skills that will make me a valuable IT professional.
            </p>
            <p style="color: white; font-size: 1.1em; margin: 15px 0;">
                I believe in continuous learning, innovation, and using technology to solve real-world problems.
            </p>
        </div>

        <div style="background: #f5f5f5; padding: 25px; border-radius: 15px; border: 2px solid black; margin: 30px 0;">
            <h3 style="color: black; margin-bottom: 20px; text-align: center;"><span class="emoji">🛠️</span>Skills I'm Developing</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div style="background: white; padding: 15px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <strong style="color: black;">Programming Languages</strong>
                    <p style="color: black; margin: 10px 0;">PHP, JavaScript, Python, Java</p>
                </div>
                <div style="background: white; padding: 15px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <strong style="color: black;">Web Technologies</strong>
                    <p style="color: black; margin: 10px 0;">HTML5, CSS3, Laravel, React</p>
                </div>
                <div style="background: white; padding: 15px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <strong style="color: black;">Database Management</strong>
                    <p style="color: black; margin: 10px 0;">MySQL, SQLite, MongoDB</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection