--
-- PostgreSQL database dump
--

-- Dumped from database version 17.4 (Debian 17.4-1.pgdg120+2)
-- Dumped by pg_dump version 17.4 (Debian 17.4-1.pgdg120+2)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

DROP INDEX IF EXISTS public.cache_locks_expiration_index;
DROP INDEX IF EXISTS public.cache_expiration_index;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.etudiants DROP CONSTRAINT IF EXISTS etudiants_pkey;
ALTER TABLE IF EXISTS ONLY public.etudiants DROP CONSTRAINT IF EXISTS etudiants_matricule_unique;
ALTER TABLE IF EXISTS ONLY public.enseignants DROP CONSTRAINT IF EXISTS enseignants_pkey;
ALTER TABLE IF EXISTS ONLY public.enseignants DROP CONSTRAINT IF EXISTS enseignants_matricule_unique;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.etudiants ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.enseignants ALTER COLUMN id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP SEQUENCE IF EXISTS public.etudiants_id_seq;
DROP TABLE IF EXISTS public.etudiants;
DROP SEQUENCE IF EXISTS public.enseignants_id_seq;
DROP TABLE IF EXISTS public.enseignants;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- Name: enseignants; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.enseignants (
    id bigint NOT NULL,
    matricule character varying(255) NOT NULL,
    nom character varying(255) NOT NULL,
    prenom character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    telephone character varying(255),
    grade character varying(255) NOT NULL,
    departement character varying(255) NOT NULL,
    statut character varying(255) DEFAULT 'actif'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.enseignants OWNER TO postgres;

--
-- Name: enseignants_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.enseignants_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.enseignants_id_seq OWNER TO postgres;

--
-- Name: enseignants_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.enseignants_id_seq OWNED BY public.enseignants.id;


--
-- Name: etudiants; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.etudiants (
    id bigint NOT NULL,
    matricule character varying(255) NOT NULL,
    nom character varying(255) NOT NULL,
    prenom character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    telephone character varying(255),
    date_naissance date NOT NULL,
    statut character varying(255) DEFAULT 'actif'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.etudiants OWNER TO postgres;

--
-- Name: etudiants_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.etudiants_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.etudiants_id_seq OWNER TO postgres;

--
-- Name: etudiants_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.etudiants_id_seq OWNED BY public.etudiants.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: enseignants id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.enseignants ALTER COLUMN id SET DEFAULT nextval('public.enseignants_id_seq'::regclass);


--
-- Name: etudiants id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etudiants ALTER COLUMN id SET DEFAULT nextval('public.etudiants_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: enseignants; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.enseignants (id, matricule, nom, prenom, email, telephone, grade, departement, statut, created_at, updated_at) FROM stdin;
1	ENS-2024-001	Thiam	Mamadou	mamadou.thiam@univ.sn	781234567	Professeur	Informatique	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
2	ENS-2024-002	Kane	Aminata	aminata.kane@univ.sn	782345678	Maître de conférences	Mathématiques	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
3	ENS-2024-003	Diop	Oumar	oumar.diop@univ.sn	783456789	Chargé de cours	Physique	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
4	ENS-2024-004	Touré	Fatoumata	fatoumata.toure@univ.sn	784567890	Professeur	Informatique	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
5	ENS-2024-005	Camara	Boubacar	boubacar.camara@univ.sn	785678901	Assistant	Chimie	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
6	ENS-2024-006	Bâ	Sokhna	sokhna.ba@univ.sn	786789012	Maître de conférences	Lettres	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
7	ENS-2024-007	Seck	Aliou	aliou.seck@univ.sn	\N	Vacataire	Droit	inactif	2026-02-14 18:15:58	2026-02-14 18:15:58
8	ENS-2024-008	Ndour	Mame	mame.ndour@univ.sn	788901234	Chargé de cours	Économie	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
\.


--
-- Data for Name: etudiants; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.etudiants (id, matricule, nom, prenom, email, telephone, date_naissance, statut, created_at, updated_at) FROM stdin;
1	ETU-2024-001	Diallo	Amadou	amadou.diallo@univ.sn	771234567	2000-03-15	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
2	ETU-2024-002	Ndiaye	Fatou	fatou.ndiaye@univ.sn	772345678	2001-07-22	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
3	ETU-2024-003	Sow	Ibrahima	ibrahima.sow@univ.sn	773456789	1999-11-08	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
4	ETU-2024-004	Ba	Mariama	mariama.ba@univ.sn	774567890	2002-01-30	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
5	ETU-2024-005	Fall	Ousmane	ousmane.fall@univ.sn	775678901	2000-09-12	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
6	ETU-2024-006	Gueye	Aissatou	aissatou.gueye@univ.sn	776789012	2001-05-18	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
7	ETU-2024-007	Sarr	Moussa	moussa.sarr@univ.sn	777890123	1998-12-25	inactif	2026-02-14 18:15:58	2026-02-14 18:15:58
8	ETU-2024-008	Sy	Khady	khady.sy@univ.sn	778901234	2001-04-02	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
9	ETU-2024-009	Mbaye	Cheikh	cheikh.mbaye@univ.sn	779012345	2000-08-14	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
10	ETU-2024-010	Diouf	Awa	awa.diouf@univ.sn	770123456	2002-06-20	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
11	ETU-2024-011	Faye	Abdoulaye	abdoulaye.faye@univ.sn	\N	1999-02-28	actif	2026-02-14 18:15:58	2026-02-14 18:15:58
12	ETU-2024-012	Cissé	Rama	rama.cisse@univ.sn	771122334	2001-10-10	inactif	2026-02-14 18:15:58	2026-02-14 18:15:58
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000001_create_cache_table	1
2	2024_01_01_000001_create_etudiants_table	1
3	2024_01_01_000002_create_enseignants_table	1
\.


--
-- Name: enseignants_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.enseignants_id_seq', 8, true);


--
-- Name: etudiants_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.etudiants_id_seq', 12, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 3, true);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: enseignants enseignants_matricule_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.enseignants
    ADD CONSTRAINT enseignants_matricule_unique UNIQUE (matricule);


--
-- Name: enseignants enseignants_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.enseignants
    ADD CONSTRAINT enseignants_pkey PRIMARY KEY (id);


--
-- Name: etudiants etudiants_matricule_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etudiants
    ADD CONSTRAINT etudiants_matricule_unique UNIQUE (matricule);


--
-- Name: etudiants etudiants_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etudiants
    ADD CONSTRAINT etudiants_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- PostgreSQL database dump complete
--

