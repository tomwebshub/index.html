<?
require_once 'config.php';
$message = '';
// retriving and chatching the data that has been send from the html form
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Validating if there is data in the variable
    if ($name){
        $stmt = $dbConnection->prepare('INSERT INTO contactform(Name, Telephone, Email, Message) VALUES (?,?,?,?)');
        $stmt->bind_param('siss', $name, $telephone, $email, $message);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
    else {
        $message = 'Name is required';
    }

}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <title>Contact Form</title>
        <style>
         .contact-form {
                flex: 1;
                background: rgba(50, 185, 106, 0.1);
                padding: 30px;
                border-radius: 20px;
                border: solid rgb(1, 122, 92);
                backdrop-filter: blur(10px);
                box-shadow: 0 8px 15px rgba(0,0,0,2);
            }
            
         .form-group {
                margin-bottom: 20px;
            }
            
         .form-group label {
                display: block;
                margin-bottom: 8px;
            }
            
         .form-group input,
         .form-group textarea {
                width: 100%;
                padding: 12px 15px;
                border: none;
                background: rgba(255, 255, 255, 0.15);
                border-radius: 5px;
                color: var(--light);
                font-family: 'Poppins', sans-serif;
            }
            
         .form-group textarea {
                height: 120px;
                resize: none;
            }
            
         .form-group input::placeholder,
         .form-group textarea::placeholder {
                color: rgba(255, 255, 255, 0.7);
            }
        </style>
    </head>
    <body>
        <div class="contact-form" method="POST" action="form.php">
            <form>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" placeholder="Your Name">
                </div>
                <div class="form-group">
                    <label for="telephone">Telephone</label>
                    <input type="number" id="telephone" placeholder="Your Telephone Number">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="Your Email">
                </div>
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" placeholder="Your Message"></textarea>
                </div>
                
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </body>
</html>
