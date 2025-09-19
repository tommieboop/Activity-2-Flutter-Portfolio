@extends('layouts.app')

@section('title', 'Contact - Gabrielle Rae M. Baltzar')

@section('content')
<div class="section">
    <h1><span class="emoji">📧</span>Get In Touch</h1>
    
    <div style="background: white; border: 2px solid black; padding: 30px; border-radius: 20px; margin: 20px 0; box-shadow: 0 8px 16px rgba(0,0,0,0.3);">
        <h2 style="color: black; text-align: center; margin-bottom: 30px;">Contact Gabrielle Rae M. Baltzar</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 30px 0;">
            <div style="background: #f5f5f5; padding: 25px; border-radius: 15px; border: 2px solid black;">
                <h3 style="color: black; margin-bottom: 20px; text-align: center;"><span class="emoji">📞</span>Contact Information</h3>
                <div style="background: white; padding: 20px; border-radius: 10px; border: 2px solid black; margin: 15px 0; text-align: center;">
                    <span style="font-size: 2em; display: block; margin-bottom: 10px;">🎓</span>
                    <p style="color: black; font-size: 1.1em; margin: 5px 0;"><strong>Student:</strong> BSIT-204</p>
                    <p style="color: black; font-size: 1em; margin: 5px 0;">Global Reciprocal Colleges</p>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; border: 2px solid black; margin: 15px 0; text-align: center;">
                    <span style="font-size: 2em; display: block; margin-bottom: 10px;">📧</span>
                    <p style="color: black; font-size: 1em; margin: 5px 0;">Available for academic collaborations</p>
                    <p style="color: black; font-size: 1em; margin: 5px 0;">and project partnerships</p>
                </div>
            </div>
            
            <div style="background: #f5f5f5; padding: 25px; border-radius: 15px; border: 2px solid black;">
                <h3 style="color: black; margin-bottom: 20px; text-align: center;"><span class="emoji">💬</span>Send a Message</h3>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <input type="text" placeholder="Your Name" style="padding: 15px; border: 2px solid black; border-radius: 10px; font-family: 'Comic Sans MS', cursive; font-size: 1em;">
                    <input type="email" placeholder="Your Email" style="padding: 15px; border: 2px solid black; border-radius: 10px; font-family: 'Comic Sans MS', cursive; font-size: 1em;">
                    <textarea placeholder="Your Message" rows="4" style="padding: 15px; border: 2px solid black; border-radius: 10px; font-family: 'Comic Sans MS', cursive; font-size: 1em; resize: vertical;"></textarea>
                    <button type="button" style="background: black; color: white; padding: 15px; border: 2px solid white; border-radius: 25px; font-family: 'Comic Sans MS', cursive; font-size: 1.1em; font-weight: bold; cursor: pointer; transition: all 0.3s ease;" 
                            onmouseover="this.style.background='white'; this.style.color='black'; this.style.border='2px solid black';"
                            onmouseout="this.style.background='black'; this.style.color='white'; this.style.border='2px solid white';">
                        📩 Send Message
                    </button>
                </form>
            </div>
        </div>

        <div style="background: black; color: white; padding: 25px; border-radius: 15px; margin: 30px 0; border: 2px solid white; text-align: center;">
            <h3 style="color: white; margin-bottom: 20px;"><span class="emoji">🤝</span>Let's Connect!</h3>
            <p style="color: white; font-size: 1.2em; margin: 15px 0;">
                I'm always excited to connect with fellow students, instructors, and IT professionals.
            </p>
            <p style="color: white; font-size: 1.1em; margin: 15px 0;">
                Whether it's about academic projects, technology discussions, or collaboration opportunities, 
                feel free to reach out!
            </p>
        </div>

        <div style="background: #f5f5f5; padding: 25px; border-radius: 15px; border: 2px solid black; margin: 30px 0;">
            <h3 style="color: black; margin-bottom: 20px; text-align: center;"><span class="emoji">🌟</span>Available For</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div style="background: white; padding: 20px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <span style="font-size: 2em; display: block; margin-bottom: 10px;">👥</span>
                    <strong style="color: black;">Group Projects</strong>
                    <p style="color: black; margin: 10px 0;">Academic collaborations and team assignments</p>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <span style="font-size: 2em; display: block; margin-bottom: 10px;">🔧</span>
                    <strong style="color: black;">Technical Discussions</strong>
                    <p style="color: black; margin: 10px 0;">Sharing knowledge about IT trends and technologies</p>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; border: 2px solid black; text-align: center;">
                    <span style="font-size: 2em; display: block; margin-bottom: 10px;">📚</span>
                    <strong style="color: black;">Study Sessions</strong>
                    <p style="color: black; margin: 10px 0;">Peer learning and exam preparations</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection