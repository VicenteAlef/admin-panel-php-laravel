<!doctype html>
<html lang="pt-PT">
    <head>
        <meta charset="utf-8" />
        <title>Código de Verificação</title>
    </head>
    <body
        style="
            font-family: Arial, sans-serif;
            background-color: #f9fafb;
            padding: 20px;
            margin: 0;
        "
    >
        <div
            style="
                max-width: 500px;
                margin: 0 auto;
                background: #ffffff;
                padding: 30px;
                border-radius: 8px;
                border: 1px solid #e5e7eb;
                text-align: center;
            "
        >
        
            <h2 style="color: #1f2937; margin-bottom: 20px; font-size: 24px">
                Código de Acesso
            </h2>

            <p style="color: #4b5563; font-size: 16px; line-height: 1.5">
                Aqui está o seu código de verificação para acessar ao painel de
                administração do seu site {{ config('app.name') }}.
            </p>

            <div
                style="
                    margin: 30px 0;
                    padding: 15px;
                    background-color: #f3f4f6;
                    border-radius: 6px;
                    letter-spacing: 5px;
                    font-size: 28px;
                    font-weight: bold;
                    color: #2563eb;
                "
            >
                {{ $code }}
            </div>

            <p style="color: #6b7280; font-size: 14px">
                Este código expira em 15 minutos.
            </p>

            <p style="color: #9ca3af; font-size: 12px; margin-top: 30px">
                Se não solicitou este código, por favor ignore este e-mail.
            </p>

            <a
                href="http://vicentedevfreela.com.br"
                target="_blank"
                rel="noopener noreferrer"
                style="
                    text-decoration: none;
                    font-size: 10px;
                    color: rgb(70, 70, 255);
                "
                >VicenteDevFreela&copy;</a
            >
        </div>
    </body>
</html>
