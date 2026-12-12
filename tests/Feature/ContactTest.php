<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// php artisan test tests/Feature/ContactTest.php
class ContactTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Method auth
     *
     * @return void
     */
    private function auth(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
    }

    #----------------------------
    # TESTE CREATE NEW CONTACT
    #----------------------------

    /**
     * Method test_example
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_it_should_be_create_a_new_contact
     *
     * @return void
     */
    public function test_it_should_be_create_a_new_contact(): void
    {
        // Arrange
        $this->auth();

        // Action
        $response = $this->post(
            route('contacts.store'),
            [
                'name'      => 'Contact Test',
                'contact'   => '123456789',
                'email'     => 'contacttest@gmail.com'
            ]
        );

        $response->assertRedirect(route('contacts.index'));

        // Assert
        $this->assertDatabaseHas(
            'contacts',
            [
                'name'      => 'Contact Test',
                'contact'   => '123456789',
                'email'     => 'contacttest@gmail.com'
            ]
        );
    }

    /**
     * Method test_name_is_required
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_name_is_required_in_create_new_contact
     *
     * @return void
     */
    public function test_name_is_required_in_create_new_contact(): void
    {
        // Arrange
        $this->auth();

        // Action
        $response = $this->post(route('contacts.store'), [
            'name'      => '',
            'contact'   => '123456789',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Method test_minimum_length_name_in_create_new_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_minimum_length_name_in_create_new_contact
     *
     * @return void
     */
    public function test_minimum_length_name_in_create_new_contact(): void
    {
        // Arrange
        $this->auth();

        // Action
        $response = $this->post(route('contacts.store'), [
            'name'      => 'Eliv',
            'contact'   => '123456789',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Method test_maximum_length_name_in_create_new_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_maximum_length_name_in_create_new_contact
     *
     * @return void
     */
    public function test_maximum_length_name_in_create_new_contact(): void
    {
        // Arrange
        $this->auth();

        // Action
        $response = $this->post(route('contacts.store'), [
            'name'      => str_repeat('a', 25),
            'contact'   => '123456789',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['name']);
    }
}
