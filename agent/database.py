"""
Database utilities for Agent
"""

import pymysql
from contextlib import contextmanager
from typing import Dict, List, Optional, Any
from config import DB_CONFIG


class Database:
    """Simple database wrapper"""
    
    @staticmethod
    @contextmanager
    def get_connection():
        """Context manager for database connections"""
        conn = pymysql.connect(**DB_CONFIG)
        try:
            yield conn
            conn.commit()
        except Exception as e:
            conn.rollback()
            raise e
        finally:
            conn.close()
    
    @staticmethod
    def execute(query: str, params: tuple = ()) -> int:
        """Execute a query and return affected rows"""
        with Database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(query, params)
                return cursor.rowcount
    
    @staticmethod
    def fetch_one(query: str, params: tuple = ()) -> Optional[Dict]:
        """Fetch one row"""
        with Database.get_connection() as conn:
            with conn.cursor(pymysql.cursors.DictCursor) as cursor:
                cursor.execute(query, params)
                return cursor.fetchone()
    
    @staticmethod
    def fetch_all(query: str, params: tuple = ()) -> List[Dict]:
        """Fetch all rows"""
        with Database.get_connection() as conn:
            with conn.cursor(pymysql.cursors.DictCursor) as cursor:
                cursor.execute(query, params)
                return cursor.fetchall()
    
    @staticmethod
    def insert(table: str, data: Dict[str, Any]) -> int:
        """Insert a row and return last insert id"""
        fields = ', '.join(data.keys())
        placeholders = ', '.join(['%s'] * len(data))
        query = f"INSERT INTO {table} ({fields}) VALUES ({placeholders})"
        
        with Database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(query, tuple(data.values()))
                return cursor.lastrowid
    
    @staticmethod
    def update(table: str, data: Dict[str, Any], where: str, where_params: tuple = ()) -> int:
        """Update rows and return affected count"""
        set_clause = ', '.join([f"{k} = %s" for k in data.keys()])
        query = f"UPDATE {table} SET {set_clause} WHERE {where}"
        params = tuple(data.values()) + where_params
        
        with Database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(query, params)
                return cursor.rowcount


# Helper functions

def get_active_sources() -> List[Dict]:
    """Get all active sources"""
    return Database.fetch_all(
        "SELECT * FROM sources WHERE enabled = 1 ORDER BY tier, name"
    )


def create_news_item(source_id: int, title: str, url: str, 
                     fingerprint: str, excerpt: str = None,
                     published_at: str = None, theme: str = None,
                     raw_data: Dict = None) -> int:
    """Create a news item"""
    data = {
        'source_id': source_id,
        'title': title,
        'url': url,
        'fingerprint': fingerprint,
        'excerpt': excerpt,
        'published_at': published_at,
        'theme': theme,
        'raw_data': pymysql.converters.escape_string(str(raw_data)) if raw_data else None
    }
    
    try:
        return Database.insert('news_items', data)
    except pymysql.IntegrityError:
        # Duplicate fingerprint
        return 0


def get_unprocessed_news_items(limit: int = 100) -> List[Dict]:
    """Get news items not yet processed"""
    return Database.fetch_all(
        "SELECT * FROM news_items WHERE processed = 0 ORDER BY created_at DESC LIMIT %s",
        (limit,)
    )


def mark_news_item_processed(item_id: int):
    """Mark news item as processed"""
    Database.update('news_items', {'processed': 1}, 'id = %s', (item_id,))


def create_event(title: str, theme: str, tldr: str = None,
                 summary: str = None, status: str = 'draft',
                 confidence_score: float = 0.0, is_rumor: bool = False,
                 is_sensitive: bool = False, sources_json: str = None,
                 news_items_ids: str = None, entities_json: str = None) -> int:
    """Create an event"""
    data = {
        'title': title,
        'theme': theme,
        'tldr': tldr,
        'summary': summary,
        'status': status,
        'confidence_score': confidence_score,
        'is_rumor': is_rumor,
        'is_sensitive': is_sensitive,
        'sources_json': sources_json,
        'news_items_ids': news_items_ids,
        'entities_json': entities_json
    }
    
    return Database.insert('events', data)


def update_event(event_id: int, data: Dict[str, Any]) -> int:
    """Update an event"""
    return Database.update('events', data, 'id = %s', (event_id,))


def get_events_by_status(status: str, limit: int = 100) -> List[Dict]:
    """Get events by status"""
    return Database.fetch_all(
        "SELECT * FROM events WHERE status = %s ORDER BY created_at DESC LIMIT %s",
        (status, limit)
    )


def create_asset(event_id: int, asset_type: str, file_path: str,
                 file_size: int = None, metadata_json: str = None) -> int:
    """Create an asset record"""
    data = {
        'event_id': event_id,
        'type': asset_type,
        'file_path': file_path,
        'file_size': file_size,
        'metadata_json': metadata_json
    }
    
    return Database.insert('assets', data)


def create_delivery(event_id: int, channel: str, status: str = 'pending',
                    external_id: str = None, external_url: str = None,
                    error_message: str = None, metadata_json: str = None) -> int:
    """Create a delivery record"""
    data = {
        'event_id': event_id,
        'channel': channel,
        'status': status,
        'external_id': external_id,
        'external_url': external_url,
        'error_message': error_message,
        'metadata_json': metadata_json
    }
    
    return Database.insert('deliveries', data)


def update_delivery(delivery_id: int, data: Dict[str, Any]) -> int:
    """Update a delivery"""
    return Database.update('deliveries', data, 'id = %s', (delivery_id,))


def log_pipeline(stage: str, level: str, message: str,
                 context_json: str = None, event_id: int = None):
    """Log pipeline activity"""
    data = {
        'stage': stage,
        'level': level,
        'message': message,
        'context_json': context_json,
        'event_id': event_id
    }
    
    Database.insert('pipeline_logs', data)
