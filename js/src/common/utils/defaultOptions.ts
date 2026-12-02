import app from 'flarum/admin/app';

let opts: Record<string, string> | undefined;

export default function defaultOptions(): Record<string, string> {
  return (opts ??= ['mp', 'identicon', 'monsterid', 'wavatar', 'retro', 'robohash'].reduce<Record<string, string>>((o, key) => {
    o[key] = app.translator.trans(`vlssu-flarum-cravatar.admin.settings.defaults.${key}_label`, {}, true);

    return o;
  }, {}));
}
