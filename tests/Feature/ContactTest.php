<?php

namespace Tests\Feature;

use App\Models\Contact;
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
    # TEST CREATE NEW CONTACT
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
            'name'      => str_repeat('a', 256),
            'contact'   => '123456789',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Method test_contact_must_have_9_digits_in_new_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_contact_must_have_9_digits_in_new_contact
     *
     * @return void
     */
    public function test_contact_must_have_9_digits_in_new_contact(): void
    {
        // Arrange
        $this->auth();

        // Action
        $response = $this->post(route('contacts.store'), [
            'name'      => 'Contact Test',
            'contact'   => '12345678',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['contact']);
    }

    /**
     * Method test_contact_must_be_unique_in_create_new_contact
     *
     * php artisan test tests/Feature/ContactTest.php --filter=test_contact_must_be_unique_in_create_new_contact
     * 
     * @return void
     */
    public function test_contact_must_be_unique_in_create_new_contact(): void
    {
        // Arrange
        $this->auth();
        $contact = Contact::factory()->create();
        $anotherContact = Contact::factory()->create([
            'contact' => '123456789'
        ]);

        // Action
        $response = $this->post(route('contacts.store',), [
            'name'      => 'Contact Test',
            'contact'   => $anotherContact->contact,
            'email'     => $contact->email
        ]);

        $response->assertSessionHasErrors(['contact']);

        // Assert
        $this->assertDatabaseHas(
            'contacts',
            [
                'id'        => $contact->id,
                'contact'   => $contact->contact,
            ]
        );
    }

    /**
     * Method test_email_must_be_unique_in_create_new_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_email_must_be_unique_in_create_new_contact
     *
     * @return void
     */
    public function test_email_must_be_unique_in_create_new_contact(): void
    {
        // Arrange
        $this->auth();
        $contact = Contact::factory()->create();
        $anotherEmail = Contact::factory()->create([
            'email' => 'fake@gmail.com'
        ]);

        // Action
        $response = $this->post(route('contacts.store'), [
            'name'      => 'Contact Test',
            'contact'   => $contact->contact,
            'email'     => $anotherEmail->email
        ]);

        $response->assertSessionHasErrors(['email']);

        // Assert
        $this->assertDatabaseHas(
            'contacts',
            [
                'id'        => $contact->id,
                'email'     => $contact->email,
            ]
        );
    }

    /**
     * Method test_email_must_be_valid_in_create_new_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_email_must_be_valid_in_create_new_contact
     *
     * @return void
     */
    public function test_email_must_be_valid_in_create_new_contact(): void
    {
        // Assert
        $this->auth();

        // Action
        $response = $this->post(route('contacts.store'), [
            'name'      => 'Contact Test',
            'contact'   => '123456789',
            'email'     => 'invalid-email',
        ]);

        // Assert
        $response->assertSessionHasErrors(['email']);
    }

    #----------------------------
    # TEST UPDATE CONTACT
    #----------------------------

    /**
     * Method test_it_should_be_update_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_it_should_be_update_contact
     *
     * @return void
     */
    public function test_it_should_be_update_contact(): void
    {
        // Arrange
        $contact = Contact::factory()->create();
        $this->auth();

        // Action
        $response = $this->patch(
            route('contacts.update', $contact->id),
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
                'id'        => $contact->id,
                'name'      => 'Contact Test',
                'contact'   => '123456789',
                'email'     => 'contacttest@gmail.com'
            ]
        );
    }

    /**
     * Method test_name_is_required_in_update_contact
     *
     * php artisan test tests/Feature/ContactTest.php --filter=test_name_is_required_in_update_contact
     *
     * @return void
     */
    public function test_name_is_required_in_update_contact(): void
    {
        // Arrange
        $contact = Contact::factory()->create();
        $this->auth();

        // Action
        $response = $this->patch(route('contacts.update', $contact->id), [
            'name'      => '',
            'contact'   => '123456789',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseHas('contacts', [
            'id'        => $contact->id,
            'name'      => $contact->name,
        ]);
    }

    /**
     * Method test_minimum_length_name_in_update_contact
     *
     * php artisan test tests/Feature/ContactTest.php --filter=test_minimum_length_name_in_update_contact
     *
     * @return void
     */
    public function test_minimum_length_name_in_update_contact(): void
    {
        // Arrange
        $contact = Contact::factory()->create();
        $this->auth();

        // Action
        $response = $this->patch(route('contacts.update', $contact->id), [
            'name'      => str_repeat('a', 5),
            'contact'   => '123456789',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseHas('contacts', [
            'id'        => $contact->id,
            'name'      => $contact->name,
        ]);
    }

    /**
     * Method test_maximum_length_name_in_update_contact
     *
     * php artisan test tests/Feature/ContactTest.php --filter=test_maximum_length_name_in_update_contact
     *
     * @return void
     */
    public function test_maximum_length_name_in_update_contact(): void
    {
        // Arrange
        $contact = Contact::factory()->create();
        $this->auth();

        // Action
        $response = $this->patch(route('contacts.update', $contact->id), [
            'name'      => str_repeat('a', 256),
            'contact'   => '123456789',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseHas('contacts', [
            'id'        => $contact->id,
            'name'      => $contact->name,
        ]);
    }

    /**
     * Method test_contact_must_have_9_digits
     *
     * php artisan test tests/Feature/ContactTest.php --filter=test_contact_must_have_9_digits_in_update_contact
     *
     * @return void
     */
    public function test_contact_must_have_9_digits_in_update_contact(): void
    {
        // Arrange
        $contact = Contact::factory()->create();
        $this->auth();

        // Action
        $response = $this->patch(route('contacts.update', $contact->id), [
            'name'      => 'Contact Test',
            'contact'   => '12345678',
            'email'     => 'contacttest@gmail.com'
        ]);

        // Assert
        $response->assertSessionHasErrors(['contact']);
    }

    /**
     * Method test_contact_must_be_unique
     *
     * php artisan test tests/Feature/ContactTest.php --filter=test_contact_must_be_unique
     * 
     * @return void
     */
    public function test_contact_must_be_unique(): void
    {
        // Arrange
        $this->auth();
        $contact = Contact::factory()->create();
        $anotherContact = Contact::factory()->create([
            'contact' => '123456789'
        ]);

        // Action
        $response = $this->patch(route('contacts.update', $contact->id), [
            'name'      => 'Contact Test',
            'contact'   => $anotherContact->contact,
            'email'     => $contact->email
        ]);

        $response->assertSessionHasErrors(['contact']);

        // Assert
        $this->assertDatabaseHas(
            'contacts',
            [
                'id'        => $contact->id,
                'contact'   => $contact->contact,
            ]
        );
    }

    /**
     * Method test_email_must_be_unique_in_update_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_email_must_be_unique_in_update_contact
     *
     * @return void
     */
    public function test_email_must_be_unique_in_update_contact(): void
    {
        // Arrange
        $this->auth();
        $contact = Contact::factory()->create();
        $anotherEmail = Contact::factory()->create([
            'email' => 'fake@gmail.com'
        ]);

        // Action
        $response = $this->patch(route('contacts.update', $contact->id), [
            'name'      => 'Contact Test',
            'contact'   => $contact->contact,
            'email'     => $anotherEmail->email
        ]);

        $response->assertSessionHasErrors(['email']);

        // Assert
        $this->assertDatabaseHas(
            'contacts',
            [
                'id'        => $contact->id,
                'email'     => $contact->email,
            ]
        );
    }

    /**
     * Method test_email_must_be_valid_in_update_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_email_must_be_valid_in_update_contact
     *
     * @return void
     */
    public function test_email_must_be_valid_in_update_contact(): void
    {
        // Arrange
        $contact = Contact::factory()->create();
        $this->auth();

        // Action
        $response = $this->patch(route('contacts.update', $contact->id), [
            'name'      => 'Contact Test',
            'contact'   => '123456789',
            'email'     => 'invalid-email',
        ]);

        // Assert
        $response->assertSessionHasErrors(['email']);
    }

    #-----------------------------------------
    # TEST DELETE CONTACT / SOFT DELETES
    #-----------------------------------------    

    /**
     * Method test_delete_contact
     * 
     * php artisan test tests/Feature/ContactTest.php --filter=test_email_must_be_unique_in_update_contact
     *
     * @return void
     */
    public function test_delete_contact(): void
    {
        // Arrange
        $this->auth();
        $contact = Contact::factory()->create();

        // Action
        $response = $this->delete(route('contacts.destroy', $contact->id));

        $response->assertRedirect(route('contacts.index'));

        // Assert
        $this->assertSoftDeleted('contacts', [
            'id' => $contact->id
        ]);
    }
}
