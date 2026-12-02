import app from 'flarum/admin/app';

let opts: Record<string, string> | undefined;

export default function ratingOptions(): Record<string, string> {
  return (opts ??= ['g', 'pg', 'r', 'x'].reduce<Record<string, string>>((o, key) => {
    o[key] = app.translator.trans(`vlssu-flarum-cravatar.admin.settings.rating.${key}_label`, {}, true);

    return o;
  }, {}));
}
