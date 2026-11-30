<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ContactControllerTest extends WebTestCase
{
    public function testContactFormDisplay(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Formulaire de contact');
    }

    // / Info : Form data required name / firstname / message
    // / Fix : Update contact[] => form[] and update email to name and name to firstname
    public function testContactFormSubmission(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        $client->submitForm('form[send]', [
            'form[firstName]' => 'John ',
            'form[name]' => 'Doe',
            'form[message]' => 'Test message',
        ]);
        $this->assertResponseRedirects('/');
    }
}
