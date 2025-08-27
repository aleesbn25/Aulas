<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aula;
use MoonShine\UI\Fields\Text;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\UI\ComponentContract;

/**
 * @extends ModelResource<Aula>
 */
class AulaResource extends ModelResource
{
    protected string $model = Aula::class;

    protected string $title = 'Aulas';

    protected bool $createInModal = true;
 
    protected bool $editInModal = true;
 
    protected bool $detailInModal = true;
    
    /**
     * @return list<FieldContract>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
           Text::make('Capacidad'),
            Text::make('Ubicacion'),
            Text::make('Responsable'),
            Text::make('Disponibilidad'), 
        ];
    }

    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Capacidad'),
            Text::make('Ubicacion'),
            Text::make('Responsable'),
            Text::make('Disponibilidad'), 
            ])
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function detailFields(): iterable
    {
        return [
            ID::make(),
           Text::make('Capacidad'),
            Text::make('Ubicacion'),
            Text::make('Responsable'),
            Text::make('Disponibilidad'),  
        ];
    }

    /**
     * @param Aula $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [];
    }
}
