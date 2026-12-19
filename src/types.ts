export interface TeamRow {
  id: number;
  name: string;
  name_bn: string | null;
  slug: string;
  short_name: string | null;
  short_name_bn: string | null;
  logo: string | null;
  location: string | null;
  is_rcb: number | boolean;
  status: number | boolean;
  sort_order: number;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface TournamentRow {
  id: number;
  name: string;
  name_bn: string | null;
  slug: string;
  season: string | null;
  description: string | null;
  is_active: number | boolean;
  sort_order: number;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface TournamentTeamRow {
  id: number;
  tournament_id: number;
  team_id: number;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface RoleIconRow {
  id: number;
  name: string;
  name_bn: string | null;
  icon: string;
  sort_order: number;
}

export interface LocationRow {
  id: number;
  name: string;
  name_bn: string | null;
  type: 'district' | 'thana' | string;
  parent_id: number | null;
  sort_order: number;
  status: number | boolean;
}

export interface PlayerRow {
  id: number;
  team_id: number | null;
  name: string;
  phone?: string | null;
  email?: string | null;
  short_name: string | null;
  role: string | null;
  date_of_birth: string | null;
  role_icon_id: number | null;
  district_id: number | null;
  thana_id: number | null;
  village: string | null;
  post_office: string | null;
  religion: string | null;
  blood_group: string | null;
  nationality: string | null;
  debut: string | null;
  player_tag: string | null;
  status: number | boolean;
  frontend_show: number | boolean;
  jersey_number: string | number | null;
  jersey_size?: string | null;
  height?: string | null;
  facebook_id?: string | null;
  photo: string | null;
  is_captain: number | boolean;
  is_vice_captain: number | boolean;
  matches_played: number;
  runs: number;
  wickets: number;
  batting_style: string | null;
  bowling_style: string | null;
  bio: string | null;
  name_bn: string | null;
  bio_bn: string | null;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface MatchRow {
  id: number;
  match_number: number | null;
  match_name: string | null;
  match_time: string | null;
  match_info: string | null;
  tournament_id: number | null;
  opponent_team_id: number | null;
  first_team_side?: 'rcb' | 'opponent' | null;
  opponent_name: string;
  opponent_name_bn: string | null;
  opponent_short_name: string | null;
  opponent_logo: string | null;
  venue: string | null;
  match_date: string | null;
  status: 'upcoming' | 'live' | 'completed' | 'abandoned' | string;
  format: string | null;
  rcb_score: string | null;
  rcb_overs: string | null;
  rcb_extras: number | null;
  opponent_score: string | null;
  opponent_overs: string | null;
  opponent_extras: number | null;
  result_text: string | null;
  won: number | boolean | null;
  toss_winner_id: number | null;
  toss_elected: string | null;
  winner_team_id: number | null;
  player_of_match_id: number | null;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface MatchSquadRow {
  id: number;
  match_id: number;
  player_id: number;
  squad_type: string;
  position: number | null;
}

export interface MatchPlayerStatRow {
  id: number;
  match_id: number;
  player_id: number | null;
  fielder_id: number | null;
  bowler_id: number | null;
  side: 'rcb' | 'opponent' | string;
  stat_type: 'batting' | 'bowling' | string;
  name: string | null;
  sort_order: number | null;
  runs: number | null;
  balls: number | null;
  fours: number | null;
  sixes: number | null;
  dismissal: string | null;
  overs: string | null;
  maidens: number | null;
  wickets: number | null;
  wides: number | null;
  noballs: number | null;
}

export interface MatchExtraRow {
  id: number;
  match_id: number;
  side: string;
  byes: number | null;
  leg_byes: number | null;
  wides: number | null;
  no_balls: number | null;
  total: number | null;
}

export interface MatchFallOfWicketRow {
  id: number;
  match_id: number;
  side: string;
  player_id: number | null;
  name: string | null;
  score: string | null;
  wicket_no: string | number | null;
  over: string | null;
  sort_order: number | null;
}

export interface MatchCommentaryRow {
  id: number;
  match_id: number;
  side: string;
  over_number: string | number | null;
  score_at: string | null;
  ball_number: string | number | null;
  ball_per_run: string | null;
  description: string | null;
  sort_order: number | null;
}

export interface LiveScoreSessionRow {
  id: number;
  match_id: number;
  status: string;
  completion_reason: string | null;
  innings_number: number;
  max_overs: number;
  batting_side: string | null;
  first_innings_side: string | null;
  target: number | null;
  striker_id: number | null;
  non_striker_id: number | null;
  bowler_id: number | null;
  toss_winner_id: number | null;
  toss_decision: string | null;
  note: string | null;
  version: number;
  started_at: string | null;
  completed_at: string | null;
}

export interface LiveScoreDeliveryRow {
  id: number;
  match_id: number;
  innings_number: number;
  sequence: number;
  batting_side: string;
  striker_id: number | null;
  non_striker_id: number | null;
  bowler_id: number | null;
  batter_runs: number;
  extra_type: string | null;
  extra_runs: number;
  is_wicket: number | boolean;
  dismissal_type: string | null;
  dismissed_player_id: number | null;
  fielder_id: number | null;
  legal_ball: number | boolean;
  commentary: string | null;
}

export interface NewsPostRow {
  id: number;
  title: string;
  title_bn: string | null;
  slug: string;
  excerpt: string | null;
  excerpt_bn: string | null;
  content: string | null;
  content_bn: string | null;
  image: string | null;
  published_at: string | null;
  details: Array<{ label?: string; value?: string }> | string | null;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface GalleryPhotoRow {
  id: number;
  title: string | null;
  title_bn: string | null;
  image: string | null;
  sort_order: number;
  type: 'photo' | 'video' | string;
  video_code: string | null;
  thumbnail: string | null;
  date: string | null;
}

export interface SliderRow {
  id: number;
  title: string | null;
  title_bn: string | null;
  image: string;
  sort_order: number;
  is_active: number | boolean;
}

export interface SponsorRow {
  id: number;
  name: string;
  name_bn: string | null;
  logo: string | null;
  website: string | null;
  sort_order: number;
}

export interface SiteSettingRow {
  id: number;
  key: string;
  value: string | null;
}

export interface PlayerApplicationRow {
  id: number;
  name: string;
  phone: string;
  email: string | null;
  age: number | null;
  dob: string | null;
  preferred_role: string | null;
  jersey_size: string | null;
  batting_style?: string | null;
  bowling_style?: string | null;
  message: string | null;
  present_village: string | null;
  present_district_id: number | null;
  present_thana_id: number | null;
  present_post_office: string | null;
  permanent_village: string | null;
  permanent_district_id: number | null;
  permanent_thana_id: number | null;
  permanent_post_office: string | null;
  nationality: string | null;
  religion: string | null;
  blood_group: string | null;
  height: string | null;
  facebook_id: string | null;
  photo: string | null;
  added_player_id?: number | null;
  created_at?: string | null;
}

export interface FaqRow {
  id: number;
  question?: string;
  answer?: string;
}

export interface UserRow {
  id: number;
  name: string;
  email: string;
  password?: string | null;
  role_id: number | null;
  manager_id: number | null;
  is_active: number | boolean;
  avatar: string | null;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface RoleRow {
  id: number;
  name: string;
  name_bn: string | null;
  sort_order: number;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface PermissionRow {
  id: number;
  name: string;
  name_bn: string | null;
  slug: string;
  sort_order: number;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface RolePermissionRow {
  id: number;
  role_id: number;
  permission_id: number;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface UserPermissionRow {
  id: number;
  user_id: number;
  permission_id: number;
  created_at?: string | null;
  updated_at?: string | null;
}

export interface SeedData {
  teams?: TeamRow[];
  tournaments?: TournamentRow[];
  tournament_teams?: TournamentTeamRow[];
  role_icons?: RoleIconRow[];
  locations?: LocationRow[];
  players?: PlayerRow[];
  matches?: MatchRow[];
  match_squad?: MatchSquadRow[];
  match_player_stats?: MatchPlayerStatRow[];
  match_extras?: MatchExtraRow[];
  match_fall_of_wickets?: MatchFallOfWicketRow[];
  match_commentaries?: MatchCommentaryRow[];
  live_score_sessions?: LiveScoreSessionRow[];
  live_score_deliveries?: LiveScoreDeliveryRow[];
  news_posts?: NewsPostRow[];
  gallery_photos?: GalleryPhotoRow[];
  sliders?: SliderRow[];
  sponsors?: SponsorRow[];
  site_settings?: SiteSettingRow[];
  player_applications?: PlayerApplicationRow[];
  faqs?: FaqRow[];
  users?: UserRow[];
  roles?: RoleRow[];
  permissions?: PermissionRow[];
  role_permission?: RolePermissionRow[];
  user_permission?: UserPermissionRow[];
}
