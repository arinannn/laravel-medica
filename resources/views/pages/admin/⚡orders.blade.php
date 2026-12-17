<?php
 
use App\Models\Order;
use App\Models\Status;
use Livewire\Attributes\Title;
use Livewire\Component;
 
new #[Title('Все записи')] class extends Component {
    public function with(): array
    {
        return [
            'orders' => Order::with(['user', 'status'])->latest()->get(),
            'statuses' => Status::orderBy('id')->get(),
        ];
    }
 
    public function updateStatus(int $orderId, int $statusId): void
    {
        // Livewire-запросы идут на /livewire/update, поэтому проверяем права и здесь
        abort_unless(auth()->user()?->isAdmin(), 403);
 
        Order::findOrFail($orderId)->update([
            'status_id' => Status::findOrFail($statusId)->id,
        ]);
 
        \Flux\Flux::toast(variant: 'success', text: 'Статус записи обновлён');
    }
}; ?>
<section class="mx-auto w-full max-w-5xl">
    <flux:heading size="xl" level="1" class="mb-6">Все записи на приём</flux:heading>
 
    <div class="grid gap-4">
        @forelse ($orders as $order)
            <x-order-card :order="$order" wire:key="order-{{ $order->id }}">
                <x-slot:status>
                    <flux:select size="sm" class="w-48" aria-label="Статус записи №{{ $order->id }}"
                        wire:change="updateStatus({{ $order->id }}, $event.target.value)">
                        @foreach ($statuses as $status)
                            <flux:select.option :value="$status->id" :selected="$order->status_id === $status->id">
                                {{ $status->title }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                </x-slot:status>
 
                <dt class="text-zinc-500">Пациент</dt>
                <dd>{{ $order->user->fullName() }}</dd>
                <dt class="text-zinc-500">Телефон</dt>
                <dd><a class="underline" href="tel:{{ $order->user->tel }}">{{ $order->user->tel }}</a></dd>
                <dt class="text-zinc-500">Email</dt>
                <dd class="break-all"><a class="underline" href="mailto:{{ $order->user->email }}">{{ $order->user->email }}</a></dd>
            </x-order-card>
        @empty
            <flux:text>Записей пока нет.</flux:text>
        @endforelse
    </div>
</section>
