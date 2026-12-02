import Extend from 'flarum/common/extenders';
import User from 'flarum/common/models/User';

export default [
  // The `cravatar` boolean attribute tells the frontend whether the avatar
  // currently shown for a user comes from Cravatar.
  new Extend.Model(User).attribute<boolean>('cravatar'),
];
