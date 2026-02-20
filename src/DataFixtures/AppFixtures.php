<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Venue;
use App\Entity\Event;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        // Create sample users
        $users = [];
        for ($i = 1; $i <= 5; $i++) {
            $user = new User();
            $user->setEmail("user{$i}@example.com");
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'password123')
            );
            if ($i === 1) {
                $user->setRoles(['ROLE_ADMIN']);
            }
            $manager->persist($user);
            $users[] = $user;
        }

        // Create sample venues
        $venues = [];
        $venueNames = [
            'Grand Convention Center',
            'City Hall Auditorium',
            'Riverside Arena',
            'Mountain View Conference Center',
            'Downtown Plaza',
            'Lakeside Pavilion',
            'Historic Theater',
            'Tech Hub Events Space'
        ];

        foreach ($venueNames as $name) {
            $venue = new Venue();
            $venue->setName($name);
            $venue->setAddress($faker->address());
            $venue->setCapacity($faker->numberBetween(100, 5000));
            $manager->persist($venue);
            $venues[] = $venue;
        }

        // Create sample events
        $eventTitles = [
            'Tech Conference 2026',
            'Music Festival',
            'Art Exhibition Opening',
            'Business Networking Event',
            'Charity Gala',
            'Food & Wine Tasting',
            'Sports Tournament',
            'Comedy Night',
            'Fashion Show',
            'Book Fair',
            'Science Symposium',
            'Film Screening',
            'Yoga Workshop',
            'Gaming Convention',
            'Craft Beer Festival'
        ];

        $statuses = ['draft', 'published', 'published', 'published', 'cancelled', 'completed'];

        foreach ($eventTitles as $title) {
            $event = new Event();
            $event->setTitle($title);
            $event->setDescription($faker->paragraphs(3, true));
            
            $startDate = $faker->dateTimeBetween('now', '+6 months');
            $endDate = (clone $startDate)->modify('+' . $faker->numberBetween(2, 8) . ' hours');
            
            $event->setStartDate($startDate);
            $event->setEndDate($endDate);
            $event->setPrice($faker->randomFloat(2, 0, 500));
            $event->setMaxAttendees($faker->numberBetween(50, 1000));
            $event->setStatus($faker->randomElement($statuses));
            $event->setVenue($faker->randomElement($venues));
            
            $manager->persist($event);
        }

        $manager->flush();
    }
}

