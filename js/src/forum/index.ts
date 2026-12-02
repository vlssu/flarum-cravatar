import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import Button from 'flarum/common/components/Button';
import Icon from 'flarum/common/components/Icon';
import AvatarEditor from 'flarum/forum/components/AvatarEditor';
import type ItemList from 'flarum/common/utils/ItemList';
import type User from 'flarum/common/models/User';
import type Mithril from 'mithril';

export { default as extend } from './extend';

const CRAVATAR_HOME = 'https://cravatar.cn';

type CravatarUser = User & {
  cravatar?: () => boolean;
};

type CravatarAvatarEditor = AvatarEditor & {
  cravatarToggleLoading?: boolean;
};

app.initializers.add('vlssu-cravatar', () => {
  extend(AvatarEditor.prototype, 'controlItems', function (items: ItemList<Mithril.Children>) {
    const user = (this.attrs as { user: CravatarUser }).user;
    const editor = this as CravatarAvatarEditor;
    const usesCravatar = user.cravatar?.() ?? false;

    if (usesCravatar) {
      // Removing the uploaded avatar makes no sense while a Cravatar is shown.
      items.remove('remove');

      items.add(
        'cravatar',
        m(
          'a',
          {
            className: 'Button hasIcon',
            href: CRAVATAR_HOME,
            target: '_blank',
            rel: 'noopener noreferrer',
          },
          [
            m(Icon, { name: 'fas fa-edit' }),
            m('span', { className: 'Button-label' }, app.translator.trans('vlssu-flarum-cravatar.forum.settings.edit-cravatar')),
          ]
        ),
        0
      );
    }

    const allowUserToggle = app.forum.attribute<boolean>('vlssu-cravatar.allow-user-toggle');

    if (!allowUserToggle || !app.session.user || app.session.user.id() !== user.id()) {
      return;
    }

    items.add(
      'cravatar-toggle',
      m(
        Button,
        {
          className: 'Button',
          icon: usesCravatar ? 'fas fa-upload' : 'fas fa-user-circle',
          loading: editor.cravatarToggleLoading,
          onclick: async () => {
            editor.cravatarToggleLoading = true;
            m.redraw();

            try {
              // Saving the preference updates the user model in place with the
              // model returned by the API, which already carries the new
              // `avatarUrl` and `cravatar` attributes.
              await user.savePreferences({ 'vlssu-cravatar.use': !usesCravatar });
            } finally {
              editor.cravatarToggleLoading = false;
              m.redraw();
            }
          },
        },
        app.translator.trans(usesCravatar ? 'vlssu-flarum-cravatar.forum.settings.use-uploaded' : 'vlssu-flarum-cravatar.forum.settings.use-cravatar')
      ),
      0
    );
  });
});
