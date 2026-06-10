<?php

interface NotificationPort {

    public function send(
        string $to,
        string $message
    ): void;
}

class EmailNotification implements NotificationPort {

    public function send(
        string $to,
        string $message
    ): void {

        echo "EMAIL a $to: $message\n";
    }
}

class SmsNotification implements NotificationPort {

    public function send(
        string $to,
        string $message
    ): void {

        echo "SMS a $to: $message\n";
    }
}

class NullNotification implements NotificationPort {

    public function send(
        string $to,
        string $message
    ): void {}
}

class SendWelcomeUseCase {

    public function __construct(
        private NotificationPort $notification
    ){}

    public function execute(string $user): void {

        $this->notification->send(
            $user,
            "Bienvenido al sistema"
        );
    }
}

// Pruebas con cada adaptador

(new SendWelcomeUseCase(
    new EmailNotification()
))->execute("juan@mail.com");

(new SendWelcomeUseCase(
    new SmsNotification()
))->execute("3001234567");

(new SendWelcomeUseCase(
    new NullNotification()
))->execute("test");