<?php

namespace App\Form;

use App\Entity\Campaign;
use App\Entity\Template;
use App\Entity\MailingList;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class CampaignType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $client = $options['client'];
        $status = $options['status'];

        $builder
            ->add('subject', TextType::class, [
                'label' => 'Subject',
            ])
            ->add('fromName', TextType::class, [
                'label' => 'From Name',
                'required' => false,
            ])
            ->add('fromEmail', TextType::class, [
                'label' => 'From Email',
                'required' => false,
            ])
            ->add('scheduledAt', null, [
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('lists', EntityType::class, [
                'label' => 'Mailing Lists',
                'attr' => [
                    'class' => 'select2'
                ],
                'class' => MailingList::class,
                'choice_label' => 'name',
                'required' => false,
                'placeholder' => 'Select mailing lists',
                'multiple' => true,
                'query_builder' => fn($er) => $er->createQueryBuilder('ml')
                    ->where('ml.client = :client')
                    ->setParameter('client', $client),
            ])
            ->add('template', EntityType::class, [
                'class' => Template::class,
                'choice_label' => 'name',
                'required' => false,
                'placeholder' => 'Select a template',
                'query_builder' => fn($er) => $er->createQueryBuilder('t')
                    ->where('t.client = :client')
                    ->setParameter('client', $client),
            ])
            ->add('send_immediately', CheckboxType::class, [
                'mapped' => false,
                'required' => false,
                'label' => 'Send Immediately',
                'value' => 1,
                'attr' => [
                    'checked' => $status === 'send_immediately' ? true : false,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Campaign::class,
            'client' => null,
            'status' => null,
        ]);
    }
}
