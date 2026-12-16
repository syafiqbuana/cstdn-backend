<?php

namespace App\Filament\Resources\SiteSettings\Pages;

use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Arr;

class ViewSiteSetting extends Page
{
    protected static string $resource = SiteSettingResource::class;

    public ?array $data = [];

    public bool $isEditing = false;

    protected ?SiteSetting $cachedSiteSetting = null;

    public function getTitle(): string|Htmlable
    {
        return $this->isEditing ? 'Edit Site Setting' : 'Site Settings';
    }

    public function getBreadcrumbs(): array
    {
        return [
            $this->getResourceUrl() => 'Site Settings',
            '' => $this->isEditing ? 'Edit' : 'View',
        ];
    }

    public function mount(): void
    {
        $siteSetting = $this->getSiteSetting();

        abort_unless($siteSetting, 404, 'Site setting not found. Please run the site setting seeder first.');

        $this->form->fill($siteSetting->toArray());
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            EmbeddedSchema::make('form'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return SiteSettingResource::form($schema, fn (): bool => $this->isEditing)
            ->disabled(fn (): bool => ! $this->isEditing)
            ->statePath('data');
    }

    public function toggleEdit(): void
    {
        $siteSetting = $this->getSiteSetting();

        abort_unless($siteSetting, 404, 'Site setting not found. Please run the site setting seeder first.');

        $this->isEditing = ! $this->isEditing;

        $this->form->fill($siteSetting->toArray());
    }

    public function save(): void
    {
        if (! $this->isEditing) {
            return;
        }

        $siteSetting = $this->getSiteSetting();

        abort_unless($siteSetting, 404, 'Site setting not found. Please run the site setting seeder first.');

        $state = $this->form->getState();

        $data = Arr::only($state, [
            'site_logo',
            'site_landing_image',
            'instagram_username',
            'tiktok_username',
        ]);

        $siteSetting->update(array_map(
            static fn ($value): string => (string) ($value ?? ''),
            $data,
        ));

        $siteSetting->refresh();
        $this->cachedSiteSetting = $siteSetting;

        $this->form->fill($siteSetting->toArray());
        $this->isEditing = false;

        Notification::make()
            ->title('Success')
            ->body('Site setting has been updated.')
            ->success()
            ->send();
    }

    protected function getSiteSetting(): ?SiteSetting
    {
        if (isset($this->cachedSiteSetting)) {
            return $this->cachedSiteSetting;
        }

        return $this->cachedSiteSetting = SiteSetting::query()->first();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('editData')
                ->label(fn (): string => $this->isEditing ? 'Cancel' : 'Edit')
                ->icon(fn (): string => $this->isEditing ? 'heroicon-o-x-mark' : 'heroicon-o-pencil-square')
                ->color(fn (): string => $this->isEditing ? 'gray' : 'success')
                ->action('toggleEdit'),

            Action::make('saveData')
                ->label('Save')
                ->icon('heroicon-o-check')
                ->color('primary')
                ->action('save')
                ->visible(fn (): bool => $this->isEditing),
        ];
    }
}
