import { Pipe, PipeTransform } from '@angular/core';

@Pipe({
  name: 'skroc',
})
export class SkrocPipe implements PipeTransform {
     transform(value: string, limit: number = 20): string {

        if (value.length > limit) {
            return value.slice(0, limit) + '...';
        }

        return value;
    }
}
