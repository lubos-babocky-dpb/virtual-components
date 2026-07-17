import { AggregateTableComponent } from './components/AggregateTableComponent';

if (window.Alpine) {
    Alpine.data(
        'aggregatesTableComponent',
        AggregateTableComponent
    );
} else {
    console.log('===== ALPINE DOES NOT EXIST =====');
}