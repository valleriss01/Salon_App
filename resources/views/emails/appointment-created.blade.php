<!DOCTYPE html>
<html>
<head>
    <title>Подтверждение записи</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #764ba2; color: white; padding: 15px; text-align: center; border-radius: 10px; }
        .content { padding: 20px; background: #f9f9f9; margin-top: 20px; border-radius: 10px; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Салон красоты</h2>
        </div>
        <div class="content">
            <h3>Здравствуйте, {{ $appointment->client->name }}!</h3>
            <p>Вы успешно записаны в салон красоты.</p>
            <p><strong>Услуга:</strong> {{ $appointment->service->name }}</p>
            <p><strong>Мастер:</strong> {{ $appointment->master->user->name }}</p>
            <p><strong>Дата:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }}</p>
            <p><strong>Время:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p>
            <p>Ждём вас!</p>
        </div>
        <div class="footer">
            <p>Салон красоты | Если у вас есть вопросы, позвоните нам</p>
        </div>
    </div>
</body>
</html>