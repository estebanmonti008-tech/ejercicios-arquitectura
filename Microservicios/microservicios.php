class ApiGateway {

    private HttpClient $http;

    private array $services = [
        'users' => 'http://user-service',
        'orders' => 'http://order-service',
        'payments' => 'http://payment-service'
    ];

    public function __construct(HttpClient $http) {
        $this->http = $http;
    }

    public function handle(
        string $service,
        string $endpoint
    ) {

        $start = microtime(true);

        try {

            $response = $this->http->get(
                $this->services[$service] . $endpoint,
                ['timeout' => 3]
            );

            $time = microtime(true) - $start;

            $this->log("GET", $service, $time);

            return $response;

        } catch(Exception $e) {

            return [
                'error' => true,
                'message' => 'Servicio no disponible'
            ];
        }
    }

    private function log(
        string $method,
        string $service,
        float $time
    ): void {

        echo "[LOG] $method - $service - {$time}s\n";
    }
}