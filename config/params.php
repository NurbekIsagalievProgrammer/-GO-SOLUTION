<?php

return [
    'adminEmail' => 'admin@example.com',
    'supportEmail' => 'support@example.com',
    'user.passwordResetTokenExpire' => 3600,
    'jwtSecretKey' => 'your-secret-key-change-this-in-production', // В продакшене использовать переменную окружения
    'jwtIssuer' => 'http://localhost',
    'jwtAudience' => 'http://localhost',
    'jwtExpire' => 3600, // 1 час
];

