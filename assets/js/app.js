/*
 * Theme entry point: Bootstrap 5, AdminLTE 4 and one Stimulus application for Sonata's and the theme's controllers.
 * Exposes window.bootstrap (applications must not bundle Bootstrap a second time) and window.sonataApplication
 * (other scripts register their controllers on it, e.g. the datepicker of the form extensions), plus window.stimulus.
 */
import '../scss/app.scss';
import '@fortawesome/fontawesome-free/css/all.css';
import '@fortawesome/fontawesome-free/css/v4-shims.css';
import '@fontsource/source-sans-3/300.css';
import '@fontsource/source-sans-3/400.css';
import '@fontsource/source-sans-3/400-italic.css';
import '@fontsource/source-sans-3/600.css';
import '@fontsource/source-sans-3/700.css';
import 'tom-select/dist/css/tom-select.bootstrap5.css';
import '../scss/tom-select.scss';

import * as bootstrap from 'bootstrap';
import 'admin-lte';
import * as stimulus from '@hotwired/stimulus';

import CollectionController from './sonata/collection_controller';
import ConfirmExitController from './sonata/confirm_exit_controller';
import FilterController from './sonata/filter_controller';
import FilterListController from './sonata/filter_list_controller';
import PerPageController from './sonata/per_page_controller';
import ReadmoreController from './sonata/readmore_controller';
import RevisionController from './sonata/revision_controller';

import AssociationController from './controllers/association_controller';
import AutocompleteController from './controllers/autocomplete_controller';
import BackController from './controllers/back_controller';
import BatchController from './controllers/batch_controller';
import ChoiceFieldMaskController from './controllers/choice_field_mask_controller';
import ColorModeController from './controllers/color_mode_controller';
import EditController from './controllers/edit_controller';
import InlineEditController from './controllers/inline_edit_controller';
import SelectController from './controllers/select_controller';
import SidebarController from './controllers/sidebar_controller';
import SidebarMenuController from './controllers/sidebar_menu_controller';
import ClampController from './controllers/clamp_controller';
import ListFilterController from './controllers/list_filter_controller';
import SortableController from './controllers/sortable_controller';

window.bootstrap = bootstrap;

const application = stimulus.Application.start();
// global.stimulus: scripts built against Sonata's app.js (e.g. the form extensions) take Stimulus from there; set
// before the controllers, so these scripts work whatever happens below
window.stimulus = stimulus;
window.sonataApplication = application;

// A controller that fails to load must not keep the others from loading. Stimulus asks a controller's shouldLoad
// when it is registered, and Sonata's sonata-confirm-exit reads the meta tag "sonata-config" of the layout there,
// which throws on a page without it (e.g. a project's own layout).
function register(identifier, controller) {
    try {
        application.register(identifier, controller);
    } catch (error) {
        application.handleError(error, `Error loading controller "${identifier}"`, { identifier });
    }
}

register('sonata-collection', CollectionController);
register('sonata-confirm-exit', ConfirmExitController);
register('sonata-filter', FilterController);
register('sonata-filter-list', FilterListController);
register('sonata-per-page', PerPageController);
register('sonata-readmore', ReadmoreController);
register('sonata-revision', RevisionController);

register('sonata-association', AssociationController);
register('sonata-autocomplete', AutocompleteController);
register('sonata-batch', BatchController);
register('sonata-choice-field-mask', ChoiceFieldMaskController);
register('sonata-edit', EditController);
register('sonata-inline-edit', InlineEditController);
register('sonata-select', SelectController);
register('sonata-sortable', SortableController);

register('adminlte4-back', BackController);
register('adminlte4-color-mode', ColorModeController);
register('adminlte4-sidebar', SidebarController);
register('adminlte4-sidebar-menu', SidebarMenuController);
register('adminlte4-clamp', ClampController);
register('adminlte4-list-filter', ListFilterController);
