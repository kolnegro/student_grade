use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Eloquent\StudentRepository;

public function register()
{
    $this->app->bind(StudentRepositoryInterface::class, StudentRepository::class);
}