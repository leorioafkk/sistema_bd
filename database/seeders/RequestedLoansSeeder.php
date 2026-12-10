<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class RequestedLoansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Loan::query()
            ->whereHas('user', fn ($query) => $query->whereIn('email', [
                'admin@biblioteca.test',
                'bibliotecario@biblioteca.test',
            ]))
            ->delete();

        $memberRole = Role::query()->where('name', 'member')->firstOrFail();

        $luis = $this->reader(['luiscontreras@biblio.cl'], 'Luis Contreras', 'luis.contreras@biblioteca.test', 'BibliotecaDemo2026!', $memberRole->getKey());
        $ricardo = $this->reader(['ricardotorrijos@biblio.cl'], 'Ricardo Torrijos', 'ricardo.torrijos@biblioteca.test', 'BibliotecaDemo2026!', $memberRole->getKey());
        $juan = $this->reader(['juanfernandez@biblio.cl'], 'Juan Fernández', 'juan.fernandez@biblioteca.test', 'BibliotecaDemo2026!', $memberRole->getKey());
        $javiera = $this->reader(['javieramonsalve@biblio.cl'], 'Javiera Monsalve', 'javiera.monsalve@biblioteca.test', 'BibliotecaDemo2026!', $memberRole->getKey());

        $books = [];
        foreach ($this->catalogDefinitions() as [$key, $category, $title, $author]) {
            $books[$key] = $this->book($category, $title, $author);
        }

        $this->loan($luis, $books['feminist'], today()->subDays(4), 'active');
        $this->loan($ricardo, $books['automotive'], today(), 'pending');
        $this->loan($ricardo, $books['chilean_politics'], today()->subDays(8), 'active');
        $this->loan($ricardo, $books['human_body'], today()->subDays(5), 'active');
        $this->loan($juan, $books['novel_1'], today()->subDays(2), 'active');
        $this->loan($javiera, $books['informatics_1'], today()->subDays(1), 'active');
    }

    /** @param array<int, string> $legacyEmails */
    private function reader(array $legacyEmails, string $name, string $email, string $password, int $roleId): User
    {
        $user = User::query()->whereIn('email', [$email, ...$legacyEmails])->first();
        $attributes = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role_id' => $roleId,
            'status' => 'active',
        ];

        if (! $user) {
            return User::query()->create($attributes);
        }

        $user->update($attributes);

        return $user->refresh();
    }

    /** @return array<int, array{string, string, string, string}> */
    private function catalogDefinitions(): array
    {
        return [
            ['novel_1', 'Novela', 'La casa de los espíritus', 'Isabel Allende'],
            ['novel_2', 'Novela', 'La tregua', 'Mario Benedetti'],
            ['science_1', 'Ciencia', 'Cosmos', 'Carl Sagan'],
            ['science_2', 'Ciencia', 'Breve historia del tiempo', 'Stephen Hawking'],
            ['fantasy_1', 'Fantasía', 'El hobbit', 'J. R. R. Tolkien'],
            ['fantasy_2', 'Fantasía', 'La historia interminable', 'Michael Ende'],
            ['history_1', 'Historia', 'Historia mínima de Chile', 'Rafael Sagredo Baeza'],
            ['history_2', 'Historia', 'Historia de Chile', 'Sergio Villalobos'],
            ['children_1', 'Infantil', 'Papelucho', 'Marcela Paz'],
            ['children_2', 'Infantil', 'El principito', 'Antoine de Saint-Exupéry'],
            ['informatics_1', 'Informática', 'Fundamentos de programación', 'Luis Joyanes Aguilar'],
            ['informatics_2', 'Informática', 'Programación en C: metodología, algoritmos y estructuras de datos', 'Luis Joyanes Aguilar'],
            ['feminist', 'Literatura feminista', 'Mujeres, raza y clase', 'Angela Y. Davis'],
            ['feminist_2', 'Literatura feminista', 'El segundo sexo', 'Simone de Beauvoir'],
            ['automotive', 'Mecánica automotriz', 'Mecánica del automóvil', 'William H. Crouse'],
            ['automotive_2', 'Mecánica automotriz', 'Tecnología del automóvil', 'José Manuel Alonso Pérez'],
            ['chilean_politics', 'Política chilena', 'Historia contemporánea de Chile', 'Gabriel Salazar'],
            ['chilean_politics_2', 'Política chilena', 'La fronda aristocrática en Chile', 'Alberto Edwards'],
            ['human_body', 'Cuerpo humano', 'El cuerpo humano: guía ilustrada', 'Varios autores'],
            ['human_body_2', 'Cuerpo humano', 'Anatomía humana', 'Fernando Quiroz Gutiérrez'],
        ];
    }

    private function book(string $categoryName, string $title, string $author): Book
    {
        $category = Category::query()->firstOrCreate(
            ['name' => $categoryName],
            ['description' => 'Material bibliográfico de '.$categoryName.'.', 'status' => 'active'],
        );

        return Book::query()->firstOrCreate(
            ['title' => $title, 'author' => $author],
            ['category_id' => $category->getKey(), 'stock' => 5],
        );
    }

    private function loan(User $user, Book $book, Carbon $loanDate, string $status): void
    {
        Loan::query()->updateOrCreate(
            [
                'user_id' => $user->getKey(),
                'book_id' => $book->getKey(),
            ],
            [
                'pickup_location' => 'Mostrador de la biblioteca',
                'loan_date' => $loanDate->toDateString(),
                'due_date' => $loanDate->copy()->addDays(14)->toDateString(),
                'return_date' => null,
                'status' => $status,
            ],
        );
    }
}
