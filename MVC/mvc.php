class TaskModel {

    private array $tasks = [];

    public function all(): array {
        return $this->tasks;
    }

    public function create(array $task): void {
        $this->tasks[] = $task;
    }

    public function update(
        int $id,
        array $data
    ): void {

        $this->tasks[$id] = array_merge(
            $this->tasks[$id],
            $data
        );
    }

    public function delete(int $id): void {
        unset($this->tasks[$id]);
    }
}

class TaskView {

    public function renderList(array $tasks): string {

        $html = "<ul>";

        foreach($tasks as $task){

            $icon = $task['done']
                ? "✓"
                : "✗";

            $html .= "<li>$icon {$task['title']}</li>";
        }

        return $html . "</ul>";
    }

    public function renderForm(): string {

        return '
        <form>
            <input type="text" name="title">
            <button>Guardar</button>
        </form>';
    }
}

class TaskController {

    private TaskModel $model;

    public function __construct() {
        $this->model = new TaskModel();
    }

    public function index() {
        return $this->model->all();
    }

    public function store(array $data) {

        if(empty($data['title'])){
            throw new Exception(
                "Título obligatorio"
            );
        }

        $this->model->create($data);
    }

    public function update(
        int $id,
        array $data
    ) {
        $this->model->update($id,$data);
    }

    public function destroy(int $id) {
        $this->model->delete($id);
    }
}