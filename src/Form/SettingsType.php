<?php

namespace App\Form;

use App\Entity\Settings;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SettingsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('max_subscriber', IntegerType::class, [
                'label' => 'Max Subscriber',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Enter max subscriber',
                ],
            ])
            ->add('max_campaign_per_month', IntegerType::class, [
                'label' => 'Max Campaigns Per Month',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Enter max campaigns per month',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Settings::class,
        ]);
    }
}
