<html> 
<body> 
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to right, #f0f8ff, #e6f7ff);
        color: #333;
        margin: 40px;
    }
    h1 {
        color: #0066cc;
        text-align: center;
        text-shadow: 1px 1px 2px #aac;
    }
    .section {
        background: #fff;
        border-left: 6px solid #0066cc;
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .section h2 {
        color: #004d99;
        margin-top: 0;
    }
    .output {
        background: #f9f9f9;
        border-radius: 8px;
        padding: 10px 15px;
        font-family: monospace;
        color: #222;
        margin-top: 10px;
    }
</style>
<div class="section">
<h2>Nama dan Umur</h2>
<div class="output">
Selamat datang <?php echo $_POST["nama"]; ?>.<br/> 
Umur anda <?php echo $_POST["umur"]; ?> tahun. 
</div>
</div>
</body> 
</html>