<?php
 
use App\Models\Order;
use App\Models\Status;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
 
new #[Title('Запись к врачу')] class extends Component {
    public string $specialization = '';
    public string $doctor = '';
    public string $date = '';
    public string $time = '';
    public string $reason = '';
    public string $payment = '';
 
    protected function rules(): array
    {
        return [
            'specialization' => ['required', Rule::in(Order::SPECIALIZATIONS)],
            'doctor' => ['required', Rule::in(Order::DOCTORS)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:1000'],
            'payment' => ['required', Rule::in(Order::PAYMENTS)],
        ];
    }

    public function save(): void
    {
        abort_unless(auth()->user() && ! auth()->user()->isAdmin(), 403);
        $data = $this->validate();
        $data['status_id'] = Status::firstOrCreate(['title' => Status::NEW])->getKey();
 
        auth()->user()->orders()->create($data);
 
        session()->flash('success', 'Вы записаны на приём. Статус заявки — «Новая».');
        $this->redirectRoute('orders.index', navigate: true);
    }
}; ?>


<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">Запись к врачу</flux:heading>
    <flux:subheading class="mb-6">Заполните форму для записи на приём.</flux:subheading>
 
    <form wire:submit="save" class="grid gap-6 sm:grid-cols-2">
        <flux:select wire:model="specialization" label="Специализация" required>
            <flux:select.option value="">Выберите специализацию</flux:select.option>
            @foreach (\App\Models\Order::SPECIALIZATIONS as $item)
                <flux:select.option :value="$item">{{ $item }}</flux:select.option>
            @endforeach
        </flux:select>
 
        <flux:select wire:model="doctor" label="Врач" required>
            <flux:select.option value="">Выберите врача</flux:select.option>
            @foreach (\App\Models\Order::DOCTORS as $item)
                <flux:select.option :value="$item">{{ $item }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="date" type="date" label="Дата приёма" :min="now()->toDateString()" required />
        <flux:input wire:model="time" type="time" label="Время приёма" required />
 
        <flux:textarea wire:model="reason" label="Причина обращения" rows="3" class="sm:col-span-2" required
            placeholder="Опишите жалобу" />

        <flux:radio.group wire:model="payment" label="Способ оплаты" class="sm:col-span-2">
            @foreach(\App\Models\Order::PAYMENTS as $item)
                <flux:radio :value="$item" :label="$item" />
            @endforeach
        </flux:radio.group>
 
        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button :href="route('orders.index')" wire:navigate>Отмена</flux:button>
            <flux:button type="submit" variant="primary">Записаться</flux:button>
        </div>
    </form>
</section>
