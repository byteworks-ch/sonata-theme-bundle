<?php

declare(strict_types=1);

namespace Byteworks\SonataThemeBundle\Tests\App\Admin;

use Byteworks\SonataThemeBundle\Tests\App\Entity\Tag;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Show\ShowMapper;

/**
 * @extends AbstractAdmin<Tag>
 */
final class TagAdmin extends AbstractAdmin
{
    /**
     * A list template without the row of filters under the column headers (tests/App/templates/admin/tag_list.html.twig).
     */
    protected function configure(): void
    {
        $this->getTemplateRegistry()->setTemplate('list', 'admin/tag_list.html.twig');
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list->addIdentifier('name');
    }

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter->add('name');
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form->add('name');
    }

    protected function configureShowFields(ShowMapper $show): void
    {
        $show->add('name');
    }

    /**
     * The show page has a single action of an own template without a link (a form that posts).
     */
    protected function configureActionButtons(array $buttonList, string $action, ?object $object = null): array
    {
        return 'show' === $action ? ['archive' => ['template' => 'admin/tag_archive_button.html.twig']] : $buttonList;
    }
}
