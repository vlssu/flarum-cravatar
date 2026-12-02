import Extend from 'flarum/common/extenders';
import app from 'flarum/admin/app';
import defaultOptions from '../common/utils/defaultOptions';
import ratingOptions from '../common/utils/ratingOptions';

export default [
  new Extend.Admin()
    .setting(() => ({
      label: app.translator.trans('vlssu-flarum-cravatar.admin.settings.defaults.title'),
      setting: 'vlssu-cravatar.default',
      type: 'select',
      options: defaultOptions(),
      help: app.translator.trans('vlssu-flarum-cravatar.admin.settings.defaults.helptext'),
    }))
    .setting(() => ({
      label: app.translator.trans('vlssu-flarum-cravatar.admin.settings.rating.title'),
      setting: 'vlssu-cravatar.rating',
      type: 'select',
      options: ratingOptions(),
      help: app.translator.trans('vlssu-flarum-cravatar.admin.settings.rating.helptext'),
    }))
    .setting(() => ({
      label: app.translator.trans('vlssu-flarum-cravatar.admin.settings.force-default.title'),
      setting: 'vlssu-cravatar.force-default',
      type: 'bool',
      help: app.translator.trans('vlssu-flarum-cravatar.admin.settings.force-default.helptext'),
    }))
    .setting(() => ({
      label: app.translator.trans('vlssu-flarum-cravatar.admin.settings.replace-flarum-custom.title'),
      setting: 'vlssu-cravatar.replace-flarum-custom',
      type: 'bool',
      help: app.translator.trans('vlssu-flarum-cravatar.admin.settings.replace-flarum-custom.helptext'),
    }))
    .setting(() => ({
      label: app.translator.trans('vlssu-flarum-cravatar.admin.settings.allow-user-toggle.title'),
      setting: 'vlssu-cravatar.allow-user-toggle',
      type: 'bool',
      help: app.translator.trans('vlssu-flarum-cravatar.admin.settings.allow-user-toggle.helptext'),
    }))
    .setting(() => ({
      label: app.translator.trans('vlssu-flarum-cravatar.admin.settings.proxy.title'),
      setting: 'vlssu-cravatar.proxy',
      type: 'bool',
      help: app.translator.trans('vlssu-flarum-cravatar.admin.settings.proxy.helptext'),
    })),
];
