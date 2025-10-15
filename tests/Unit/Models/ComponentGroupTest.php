<?php

use Cachet\Enums\ResourceVisibilityEnum;
use Cachet\Models\Component;
use Cachet\Models\ComponentGroup;
use Cachet\Models\Incident;

it('can have components', function () {
    $group = ComponentGroup::factory()->hasComponents(2)->create();

    expect($group->components)->toHaveCount(2);
});

it('can scope to a specific visibility', function () {
    ComponentGroup::factory()->sequence(
        ['visible' => ResourceVisibilityEnum::authenticated],
        ['visible' => ResourceVisibilityEnum::guest],
        ['visible' => ResourceVisibilityEnum::hidden],
    )->count(3)->create();

    expect(ComponentGroup::query()->count())->toBe(3)
        ->and(ComponentGroup::query()->visibility(ResourceVisibilityEnum::authenticated)->count())->toBe(1)
        ->and(ComponentGroup::query()->visibility(ResourceVisibilityEnum::guest)->count())->toBe(1)
        ->and(ComponentGroup::query()->visibility(ResourceVisibilityEnum::hidden)->count())->toBe(1);
});

it('active incidents checks works', function () {
    $group = ComponentGroup::factory()->create();

    expect($group->hasActiveIncident())->toBeFalse();

    $group->components()->save(Component::factory()->create());

    expect($group->hasActiveIncident())->toBeFalse();

    $group->components->first()->incidents()->attach(
        Incident::factory()->state(['status' => 1])->create(),
        ['component_status' => 1]
    );

    expect($group->hasActiveIncident())->toBeTrue();
});

// it('can determine if it is collapsible', function () {
//     $collapsible = ComponentGroup::factory()->state(['collapsed' => 'collapsed'])->create();
//     $notCollapsible = ComponentGroup::factory()->state(['collapsed' => 'expanded'])->create();

//     expect($collapsible->isCollapsible())->toBeTrue()
//         ->and($notCollapsible->isCollapsible())->toBeFalse();
// });