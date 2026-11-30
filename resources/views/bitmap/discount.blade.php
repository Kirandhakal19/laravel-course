<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITS Privilege Card - Bitmap IT Solution</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f8fafc; color: #333; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 20px; }
        
        .header-text { text-align: center; margin-bottom: 40px; }
        .header-text h5 { color: #3b82f6; font-size: 14px; letter-spacing: 2px; text-transform: uppercase; font-weight: 700; margin-bottom: 10px; }
        .header-text h1 { color: #1e3a8a; font-size: 42px; font-weight: 700; margin-bottom: 15px; }
        .header-text p { color: #64748b; font-size: 16px; }
        .header-text p span { color: #2563eb; font-weight: 700; }

        .card-container { background: #ffffff; width: 100%; max-width: 500px; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        
        .card-container h2 { text-align: center; color: #1e3a8a; font-size: 22px; margin-bottom: 30px; display: flex; align-items: center; justify-content: center; gap: 10px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; color: #334155; font-size: 14px; margin-bottom: 8px; }
        .form-group label span { color: #e11d48; }
        .form-control { width: 100%; padding: 14px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; transition: 0.3s; background: #f8fafc; }
        .form-control:focus { outline: none; border-color: #2563eb; background: #ffffff; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        
        .btn-submit { width: 100%; background: #1e3a8a; color: white; padding: 16px; border: none; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-submit:hover { background: #2563eb; transform: translateY(-2px); }
        body {
    background-image: linear-gradient(rgba(248, 250, 252, 0.9), rgba(248, 250, 252, 0.9)), url('{{ asset("images/hero-img.png") }}');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}
    </style>
</head>
<body>

    <div class="header-text">
        <h5>Membership</h5>
        <h1>BITS Privilege Card</h1>
        <p>Get <span>10% Discount</span> on any service. Fill in your details below and your card is generated instantly.</p>
    </div>

    <div class="card-container">
        <h2><i class="fas fa-crown" style="color: #1e3a8a;"></i> Apply for your card</h2>
        
        <form action="#" method="POST">
            @csrf
            <div class="form-group">
                <label>Name <span>*</span></label>
                <input type="text" class="form-control" placeholder="Enter your full name" required>
            </div>
            
            <div class="form-group">
                <label>Phone <span>*</span></label>
                <input type="tel" class="form-control" placeholder="98XXXXXXXX" required>
            </div>
            
            <div class="form-group">
                <label>Email <span>*</span></label>
                <input type="email" class="form-control" placeholder="you@example.com" required>
            </div>
            
            <div class="form-group">
                <label>Address <span>*</span></label>
                <input type="text" class="form-control" placeholder="Your address" required>
            </div>

            <button type="submit" class="btn-submit">Get My Privilege Card</button>
        </form>
    </div>

</body>
</html>