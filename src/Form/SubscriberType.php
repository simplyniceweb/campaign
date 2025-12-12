<?php

namespace App\Form;

use App\Entity\Language;
use App\Entity\Subscriber;
use App\Entity\MailingList;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class SubscriberType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            ->add('firstName')
            ->add('lastName')
            ->add('tags')
            ->add('list', EntityType::class, [
                'required' => false,
                'class' => MailingList::class,
                'choice_label' => 'name',
                'placeholder' => 'Select a mailing list',
            ])
            ->add('language', EntityType::class, [
                'class' => Language::class,
                'choice_label' => 'name',
            ])
        ;

        $builder->get('tags')
            ->addModelTransformer(new CallbackTransformer(
            // Array -> String (for the form)
            function ($tagsArray) {
                return is_array($tagsArray) ? implode(', ', $tagsArray) : '';
            },
            // String -> Array (for saving)
            function ($tagsString) {
                return array_filter(array_map('trim', explode(',', $tagsString)));
            }
        ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Subscriber::class,
        ]);
    }
}
