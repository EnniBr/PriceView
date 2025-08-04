<?php
    if (isset($_GET['erro'])) {
        if ($_GET['erro'] == "deucerto") {
            echo "<script>alert('Email enviado');</script>";
        } elseif ($_GET['erro'] == "emailnaoencontrado") {
            echo "<script>alert('Email não encontrado');</script>";
        }
    }
    
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
    
    require_once('src/PHPMailer.php');
    require_once('src/SMTP.php');
    require_once('src/Exception.php');
    
    
    
    $mail = new PHPMailer(true);

    $nome = $_POST['txtnome'];
    $problema = $_POST['prob'];
    $texto = $_POST['texto'];
    $subject= '"' . $problema. '"'." de " . $nome;
    
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'priceviewoficial@gmail.com';
                    $mail->Password = 'iruzgpenqohyjecr';
                    $mail->Port = 587;
    
                    $mail->setFrom('priceviewoficial@gmail.com');
                    $mail->addAddress('priceviewoficial@gmail.com');
    
                    $mail->isHTML(true);
                    $mail->Subject = $subject;
                    $mail->Body = $texto;


            
                    if ($mail->send()) {
                        header("Location: pos_suporte.php?erro=deucerto");
                    } else {
                        echo 'Email não enviado';
                    }
    
    ?>
