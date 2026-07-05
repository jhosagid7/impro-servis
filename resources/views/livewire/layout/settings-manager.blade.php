<?php

use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Update user settings in the database.
     */
    public function saveSettings(array $settings): void
    {
        $user = auth()->user();
        
        if ($user) {
            $user->update([
                'settings' => $settings
            ]);
        }
    }
}; ?>

<div x-data="{}" @update-settings.window="$wire.saveSettings($event.detail)">
    {{-- Invisible component to manage settings persistence --}}
</div>
