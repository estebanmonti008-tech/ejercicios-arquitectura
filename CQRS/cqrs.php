class CommandBus {

    private array $handlers = [];

    public function register(
        string $commandClass,
        callable $handler
    ): void {

        $this->handlers[$commandClass] = $handler;
    }

    public function dispatch(
        object $command
    ) {

        $class = get_class($command);

        if (!isset($this->handlers[$class])) {
            throw new Exception(
                "No existe handler"
            );
        }

        return $this->handlers[$class]($command);
    }
}

class UpdateProductCommand {

    public function __construct(
        public string $id,
        public string $name,
        public float $price
    ){}
}

$bus = new CommandBus();

$bus->register(
    CreateProductCommand::class,
    function($cmd){
        echo "Producto creado\n";
    }
);

$bus->register(
    UpdateProductCommand::class,
    function($cmd){
        echo "Producto actualizado\n";
    }
);

$bus->dispatch(
    new CreateProductCommand(
        "Teclado",
        50
    )
);

$bus->dispatch(
    new UpdateProductCommand(
        "1",
        "Mouse",
        30
    )
);