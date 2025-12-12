<?php

namespace App\Form\Admin;

use App\Entity\Template;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class TemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Template Name',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter template name'
                ]
            ])
            ->add('htmlContent', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'class' => 'form-control ckeditor-field',
                    'rows' => 6,
                    'placeholder' => '<h1>Hello</h1>'
                ]
            ])
            ->add('textContent', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'class' => 'form-control ckeditor-field',
                    'rows' => 4,
                    'placeholder' => 'Hello world...'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Template::class,
        ]);
    }
}
