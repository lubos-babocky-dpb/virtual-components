import { AggregateTableComponent } from './components/AggregateTableComponent.js';

if (window.Alpine) {
    Alpine.data(
        'aggregatesTableComponent',
        () => { return new AggregateTableComponent(); }
    );
} else {
    console.log('===== ALPINE DOES NOT EXIST =====');
}


