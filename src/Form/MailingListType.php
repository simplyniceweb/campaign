<?php

namespace App\Form;

use App\Entity\MailingList;
use Symfony\Component\Form\AbstractType;
use App\Form\SubscriberAutocompleteField;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\UX\Autocomplete\Form\AsEntityAutocompleteField;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

#[AsEntityAutocompleteField]
class MailingListType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $client = $options['client'];
        
        $builder
            ->add('name', TextType::class)
            ->add('description', TextareaType::class)
            ->add('subscriber', SubscriberAutocompleteField::class)
            ->add('file', FileType::class, [
            'label' => 'Subscribers (CSV file)',
            'mapped' => false,
            'required' => false,
            'constraints' => [
                new File([
                    'maxSize' => '2M',
                    'mimeTypes' => [
                        'text/csv',
                        'text/plain',
                        'application/csv',
                        'application/vnd.ms-excel'
                    ],
                    'mimeTypesMessage' => 'Please upload a valid CSV file.',
                ])
            ]
        ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MailingList::class,
            'client' => null
        ]);
    }
}
