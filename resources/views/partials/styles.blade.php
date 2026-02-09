<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }

    main {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
        min-height: 100vh;
    }

    .container {
        background: white;
        padding: 50px;
        border-radius: 24px;
        box-shadow: 0 25px 70px rgba(0,0,0,0.3);
        max-width: 900px;
        width: 100%;
        animation: fadeIn 0.6s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        color: #667eea;
        text-align: center;
        margin-bottom: 10px;
        font-size: 2.8em;
        font-weight: 700;
    }

    .subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 35px;
        font-size: 1.1em;
    }

    .form-group {
        margin-bottom: 30px;
    }

    label {
        display: block;
        margin-bottom: 10px;
        color: #333;
        font-weight: 600;
        font-size: 1.05em;
    }

    input[type="date"] {
        width: 100%;
        padding: 15px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    input[type="date"]:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    button, .btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    button:hover, .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }

    button:active, .btn:active {
        transform: translateY(0);
    }

    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-size: 0.95em;
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .alert-error {
        background: #fee;
        color: #c33;
        border-left: 4px solid #c33;
    }

    .error-text {
        color: #e53e3e;
        font-size: 0.9em;
        margin-top: 8px;
    }

    .zodiac-icons {
        text-align: center;
        font-size: 2.5em;
        margin-bottom: 20px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .card {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
        border-left: 5px solid #667eea;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    }

    .card h3 {
        color: #667eea;
        margin-bottom: 15px;
        font-size: 1.5em;
        font-weight: 600;
    }

    .card p {
        color: #333;
        line-height: 1.8;
        font-size: 1.05em;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-top: 35px;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: scale(1.05);
    }

    .stat-card h4 {
        font-size: 0.95em;
        margin-bottom: 12px;
        opacity: 0.95;
        font-weight: 500;
    }

    .stat-card p {
        font-size: 1.4em;
        font-weight: 700;
    }

    .back-button {
        display: inline-block;
        margin-top: 35px;
        padding: 15px 35px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .back-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }
</style>
