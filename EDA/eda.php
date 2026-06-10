class EventBus {

    private array $listeners = [];

    public function subscribe(
        string $event,
        callable $handler
    ): void {

        $this->listeners[$event][] = [
            'handler' => $handler,
            'once' => false
        ];
    }

    public function subscribeOnce(
        string $event,
        callable $handler
    ): void {

        $this->listeners[$event][] = [
            'handler' => $handler,
            'once' => true
        ];
    }

    public function unsubscribe(
        string $event,
        callable $handler
    ): void {

        unset($this->listeners[$event]);
    }

    public function publish(
        string $event,
        array $payload
    ): void {

        foreach ($this->listeners[$event] ?? [] as $key => $listener) {

            $listener['handler']($payload);

            if ($listener['once']) {
                unset($this->listeners[$event][$key]);
            }
        }
    }
}

$bus = new EventBus();

$bus->subscribe('user.registered',
    fn($user) => print("Email bienvenida\n")
);

$bus->subscribe('user.registered',
    fn($user) => print("Crear perfil\n")
);

$bus->subscribe('user.registered',
    fn($user) => print("Registrar analytics\n")
);