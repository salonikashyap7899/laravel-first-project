@extends('layouts.app')

@section('content')
<div style="min-height:100vh; background: linear-gradient(135deg, #667eea, #764ba2); display:flex; justify-content:center; align-items:center; padding:20px;">

    <!-- Card -->
    <div style="background: rgba(255,255,255,0.1); backdrop-filter: blur(12px); border-radius: 20px; padding: 40px; text-align:center; max-width: 600px; width:100%; color: #fff; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        
        <h1 style="font-size: 36px; font-weight: bold; margin-bottom: 20px;">
            👋 Welcome, <span style="color: #ffd700;">{{ Auth::user()->name }}</span>
        </h1>
        
        <p style="font-size: 18px; color: #eaeaea; margin-bottom: 30px; line-height:1.6;">
            You are successfully logged in to your account. <br>
            Let’s build something amazing today 🚀
        </p>
        
        <!-- Buttons -->
``
            <a href="#features"
               style="text-decoration:none; background:#06d6a0; color:white; padding:12px 24px; border-radius:12px; font-weight:600; box-shadow:0 6px 15px rgba(0,0,0,0.2); transition:0.3s;">
                Explore
            </a>
        </div>
    </div>
</div>


@endsection
