<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{User, Order, Status};
use Livewire\Livewire;

class MedLineTest extends TestCase
{
    use RefreshDatabase;
    private function patient(string $login): User {
        return User::create(['lastname'=>'Тестовая','firstname'=>'Анна','middlename'=>'Ивановна','tel'=>'+79991234567','email'=>$login.'@example.test','login'=>$login,'password'=>'password123']);
    }
    public function test_registration_login_and_validation(): void {
        $data=['lastname'=>'Иванова','firstname'=>'Анна','tel'=>'+79991234567','email'=>'anna@example.test','login'=>'anna','password'=>'password123','password_confirmation'=>'password123'];
        $this->post('/register',$data)->assertSessionHasNoErrors()->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users',['login'=>'anna','role'=>'user','email'=>'anna@example.test']);
        $this->post('/logout');
        $this->post('/login',['login'=>'anna','password'=>'wrong'])->assertSessionHasErrors(['login'=>'Неверный логин или пароль.']);
        $this->post('/login',['login'=>'anna','password'=>'password123'])->assertSessionHasNoErrors();
    }
    public function test_missing_new_status_is_created_without_seeder(): void {
        $patient=$this->patient('missing_status');
        $this->actingAs($patient);
        $this->assertDatabaseCount('statuses',0);
        Livewire::test('pages::orders.create')->set('specialization',Order::SPECIALIZATIONS[0])->set('doctor',Order::DOCTORS[0])->set('date',now()->addDay()->toDateString())->set('time','11:00')->set('reason','Без предварительного сидера')->set('payment',Order::PAYMENTS[0])->call('save')->assertHasNoErrors();
        $this->assertSame('новая',Order::firstOrFail()->status->title);
        $this->assertDatabaseCount('statuses',1);
    }
    public function test_phone_is_normalized_and_partial_number_rejected(): void {
        $action=app(\App\Actions\Fortify\CreateNewUser::class);
        $data=['lastname'=>'Иванова','firstname'=>'Анна','tel'=>'8 (999) 123-45-67','email'=>'mask@example.test','login'=>'mask','password'=>'password123','password_confirmation'=>'password123'];
        $user=$action->create($data);
        $this->assertSame('+7 (999) 123-45-67',$user->tel);
        $data['login']='mask2';$data['email']='mask2@example.test';$data['tel']='+7 (999) 12';
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $action->create($data);
    }
    public function test_original_flux_profile_and_settings_work(): void {
        $this->seed();
        $admin=User::where('login','administrator')->firstOrFail();
        $this->actingAs($admin);
        $this->get('/settings/profile')->assertOk();
        $this->get('/settings/security')->assertOk();
        $this->get('/settings/appearance')->assertOk();
        Livewire::test('pages::settings.profile')->call('updateProfileInformation')->assertHasNoErrors();
        $this->assertSame('+7 (000) 000-00-00',$admin->fresh()->tel);
        $this->get('/register');
    }
    public function test_roles_orders_and_livewire_actions(): void {
        $this->seed();
        $a=$this->patient('patient_a');$b=$this->patient('patient_b');
        $admin=User::where('login','administrator')->firstOrFail();
        $this->post('/login',['login'=>'administrator','password'=>'administrator'])->assertSessionHasNoErrors();
        $this->get('/dashboard')->assertRedirect('/admin/orders');
        $this->get('/orders/create')->assertForbidden();
        $this->get('/orders')->assertForbidden();
        $this->actingAs($a)->get('/admin/orders')->assertForbidden();
        $this->get('/orders/create')->assertOk();
        Livewire::test('pages::orders.create')->set('specialization',Order::SPECIALIZATIONS[0])->set('doctor',Order::DOCTORS[0])->set('date',now()->addDay()->toDateString())->set('time','10:00')->set('reason','Проверка изоляции пациента А')->set('payment',Order::PAYMENTS[0])->call('save')->assertHasNoErrors()->assertRedirect(route('orders.index'));
        $order=Order::firstOrFail();$this->assertSame($a->id,$order->user_id);$this->assertSame('новая',$order->status->title);
        $this->get('/orders')->assertSee('Проверка изоляции пациента А');
        $this->actingAs($b)->get('/orders')->assertDontSee('Проверка изоляции пациента А');
        $this->actingAs($admin)->get('/admin/orders')->assertOk()->assertSee($a->email)->assertSee($a->tel);
        foreach(Status::all() as $status) {
            Livewire::test('pages::admin.orders')->call('updateStatus',$order->id,$status->id)->assertHasNoErrors();
            $this->assertSame($status->id,$order->fresh()->status_id);
        }
        $this->actingAs($admin);
        Livewire::test('pages::orders.create')->call('save')->assertForbidden();
        $this->actingAs($a);
        Livewire::test('pages::admin.orders')->call('updateStatus',$order->id,Status::first()->id)->assertForbidden();
    }
}
