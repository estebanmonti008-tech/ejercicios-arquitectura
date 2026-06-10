// Dominio
class Product {

    public function __construct(
        public int $id,
        public string $name,
        public float $price
    ){}
}

// Infraestructura
class ProductRepository {

    private array $products = [];

    public function findAll(): array {
        return $this->products;
    }

    public function save(Product $product): void {
        $this->products[] = $product;
    }
}

// Aplicación
class CreateProductUseCase {

    public function __construct(
        private ProductRepository $repo
    ){}

    public function execute(Product $product): void {

        if ($product->price <= 0) {
            throw new Exception(
                "El precio debe ser mayor a 0"
            );
        }

        $this->repo->save($product);
    }
}

// Presentación
class ProductController {

    public function store(array $data): void {

        $repo = new ProductRepository();

        $useCase = new CreateProductUseCase($repo);

        $product = new Product(
            $data['id'],
            $data['name'],
            $data['price']
        );

        $useCase->execute($product);
    }
}