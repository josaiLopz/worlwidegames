<style>
    .contact-email-container {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        color: #333;
    }

    .contact-email-container h2 {
        color: #0056b3;
        border-bottom: 2px solid #0056b3;
        padding-bottom: 0.5rem;
        margin-top: 0;
    }

    .contact-email-container p {
        margin-bottom: 0.75rem;
    }

    .contact-email-container strong {
        font-weight: bold;
    }

    .contact-email-container .message-content {
        margin-top: 1.5rem;
        padding: 1rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        background-color: #f9f9f9;
    }
</style>
<h2>Nuevo mensaje de contacto</h2>
<p><strong>Nombre:</strong> {{ $name }}</p>
<p><strong>Correo:</strong> {{ $email }}</p>
<p><strong>Teléfono:</strong> {{ $phone }}</p>
<p><strong>Asunto:</strong> {{ $subject }}</p>
<p><strong>Mensaje:</strong></p>
<p>{{ $message }}</p>
