<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BoardMe - Sign Up</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #1E3DBE;
    }

    .container {
      width: 900px;
      height: 550px;
      display: flex;
      border-radius: 10px;
      overflow: hidden;
      background-color: white;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    }

    /* Panel Izquierdo (Login) */
    .left-panel {
      background-color: #1E3DBE;
      color: #fff;
      width: 40%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 40px;
    }

    .left-panel h2 {
      font-size: 1.2rem;
      margin-bottom: 15px;
    }

    .left-panel p {
      font-size: 0.9rem;
      margin-bottom: 25px;
      color: #dfe3ff;
    }

    .left-panel button {
      background: transparent;
      color: white;
      border: 1px solid white;
      padding: 10px 30px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    .left-panel button:hover {
      background: white;
      color: #1E3DBE;
    }

    /* Panel Derecho (Sign Up) */
    .right-panel {
      width: 60%;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .right-panel h2 {
      margin-bottom: 10px;
      color: #333;
    }

    .right-panel p {
      color: #777;
      font-size: 0.9rem;
      margin-bottom: 25px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .name-fields {
      display: flex;
      gap: 10px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 0.9rem;
    }

    .terms {
      display: flex;
      align-items: center;
      font-size: 0.85rem;
      color: #555;
    }

    .terms input {
      margin-right: 8px;
    }

    .terms a {
      color: #1E3DBE;
      text-decoration: none;
    }

    .terms a:hover {
      text-decoration: underline;
    }

    .signup-btn {
      background-color: #1E3DBE;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.3s;
    }

    .signup-btn:hover {
      background-color: #152b8a;
    }

    .social-login {
      text-align: center;
      margin-top: 20px;
    }

    .social-login p {
      color: #777;
      font-size: 0.9rem;
      margin-bottom: 10px;
    }

    .social-buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .social-buttons button {
      border: 1px solid #ccc;
      background: white;
      border-radius: 5px;
      padding: 10px 20px;
      cursor: pointer;
      transition: 0.3s;
    }

    .social-buttons button:hover {
      background-color: #f0f0f0;
    }
  </style>
</head>
<body>

  <div class="container">
    <!-- Panel Izquierdo -->
    <div class="left-panel">
      <h2>Already Signed up?</h2>
      <p>Log in to your account so you can continue building and editing your onboarding flows.</p>
      <button>LOG IN</button>
    </div>

    <!-- Panel Derecho -->
    <div class="right-panel">
      <h2>Sign Up for an Account</h2>
      <p>Let’s get you all set up so you can start creating your first onboarding experience.</p>

      <form>
        <div class="name-fields">
          <input type="text" placeholder="Your first name">
          <input type="text" placeholder="Your last name">
        </div>
        <input type="email" placeholder="Enter your email address">
        <input type="password" placeholder="Enter a strong password">
        <div class="terms">
          <input type="checkbox" id="terms">
          <label for="terms">I accept BoardMe’s <a href="#">Terms & Conditions</a></label>
        </div>
        <button type="submit" class="signup-btn">SIGN UP</button>
      </form>

      <div class="social-login">
        <p>Or sign up using</p>
        <div class="social-buttons">
          <button>G</button>
          <button>f</button>
          <button>t</button>
        </div>
      </div>
    </div>
  </div>
</body>
</html>